<?php

namespace App\Repositories\Aircon;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Models\Aircon\AirconOrderDetail;
use App\Models\HousekeepingService\HousekeepingServiceOrderDetail;
use App\Models\Order;
use App\Models\OrderVendor;
use App\Models\PointHistory;
use App\Models\Service\ServiceArea;
use App\Models\Service\ServicePrice;
use App\Models\Transaction;
use App\Repositories\BaseRepository;
use App\Services\CustomerNotificationService;
use App\User;

class OrderRepository extends BaseRepository
{
    public function __construct(Order $model, User $vendorUsrModel, Transaction $transactionModel, AirconOrderDetail $airconOrdDetailModel, ServicePrice $srvPriceModel, PointHistory $pointHistoryModel, HousekeepingServiceOrderDetail $houseKeepingOrdDetailModel, OrderVendor $orderVendorModel, CustomerNotificationService $customerNotificationService)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->transactionModel = $transactionModel;
        $this->airconOrdDetailModel = $airconOrdDetailModel;
        $this->srvPriceModel = $srvPriceModel;
        $this->pointHistoryModel = $pointHistoryModel;
        $this->houseKeepingOrdDetailModel = $houseKeepingOrdDetailModel;
        $this->orderVendorModel = $orderVendorModel;
        $this->perPage = config('enums.perPage');
        $this->publishStatus = config('enums.publishStatus');
        $this->pendingStatus = config('enums.orderStatus.pending');
        $this->inProgessStatus = config('enums.orderStatus.inProgress');
        $this->doneStatus = config('enums.orderStatus.done');
        $this->cancelStatus = config('enums.orderStatus.rejected');
        $this->pricePerPoint = config('point.airconservice.price_per_point');
        $this->houseKeepingId = config('enums.houseKeepingId');
        $this->airconServiceId = config('enums.serviceCategory.aircon');
        $this->customerNotificationService = $customerNotificationService;
    }

    public function orderInfoById($id, $authUserId)
    {
        $order = $this->getById($id);
        $userInfo = $this->getUserInfo($authUserId);

        return OrderVendor::where('order_id', $order->id)->where('vendor_id', $userInfo->vendor_id)->first();
    }

    public function orderDetailAccept($id, $vendorId)
    {
        $vendorOrder = $this->getByIdWhenOrderStatusInProgess($id);

        if (!$vendorOrder) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $vendorOrder->update([
            'order_status' => 1,
            'vendor_id' => $vendorId,
        ]);

        return $this->getById($id);
    }

    public function getAirconOrderListByAuthId($filter, $request)
    {
        $userInfo = $this->getUserInfo($request->auth_user_id);

        $avaService = $this->checkAvailableServiceWithAuthId($this->airconServiceId, $request->auth_user_id);

        if (!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
        $zones = [];
        $township= [];
        $surveyStatus = (bool)$request->surveyStatus;
        if (!$surveyStatus) {
            $areas = $this->getSerivceArealistByVendorIdAndServiceId($userInfo->vendor_id, $this->airconServiceId);

            if ($areas->isEmpty()) {
                return ['result' => [], 'nextId' => null];
            }

            foreach ($areas as $area) {
                $zones[] = $area->zone_id;
                $township[] = $area->township_id;
            }
        }
        $getOrderVendorInfo = $this->orderVendorModel->where('vendor_id', $userInfo->vendor_id)
                                                    ->where('service_category_id', $this->airconServiceId)
                                                    ->pluck('order_id');

        $nextId = $request->nextId;

        $getAll = Order::filter($filter)->where(function ($query) use ($nextId, $zones, $township, $getOrderVendorInfo, $surveyStatus) {
            if ($nextId != 0) {
                $query->where('id', '<=', $nextId);
            }
            $query->where('service_category_id', $this->airconServiceId);
            if (count($getOrderVendorInfo) != 0) {
                $query->where(function ($q) use ($getOrderVendorInfo) {
                    $q->whereIn('id', $getOrderVendorInfo);
                    $q->where('vendor_id', 0);
                    $q->orWhere('order_status', $this->pendingStatus);
                });
            }
            $query->where('vendor_id', 0);
            $query->where('order_status', $this->pendingStatus);
            if (!$surveyStatus) {
                $query->where('survey_status', config('enums.survey.notSurvey'));
                $query->whereIn('zone_id', $zones);
                $query->whereIn('township_id', $township);
            } else {
                $query->where('survey_status', '>', config('enums.survey.survey'));
            }
        })->orderBy('id', 'DESC')->limit($this->perPage + 1)->get();

        $totalCount = $getAll->count();
        if ($totalCount > 10) {
            $this->nextId = $getAll[10]->id;
            unset($getAll[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ['result' => $getAll, 'nextId' => $this->nextId];
    }

    public function estimatePrice($orders, $vendorId)
    {
        foreach ($orders as $order) {
            $getOrderDetail = $this->houseKeepingOrdDetailModel->where('order_id', $order->id)->first();
            $servicePriceDetail = $this->srvPriceModel->where('service_type_id', $getOrderDetail->service_type_id)->where('vendor_id', $vendorId)->first();
            $qtyPrice = $getOrderDetail->duration * $servicePriceDetail->price;
            $order->total_price = $qtyPrice - ($order->point * $this->pricePerPoint);
        }
    }

    public function getByIdWhenOrderStatusInProgess($id)
    {
        return $this->model->where('order_status', 0)->where('id', $id)->first();
    }

    public function orderConfirm($request, $serviceCategoryID)
    {
        $vendorUser = $this->vendorUsrModel->where('id', $request->auth_user_id)->first();

        $vendorOrder = $this->model->where('id', $request->orderId)->where('order_status', $this->pendingStatus)->first();

        $transOrder = $this->transactionModel->where('reference_id', $request->orderId)->first();
        if ($transOrder) {
            throw new NotFoundException(trans('message.orderExist'));
        }

        $this->updatePointHistory($request->orderId, $vendorUser->vendor_id, $this->pendingStatus, $this->inProgessStatus);

        if ($serviceCategoryID == $this->airconServiceId) {
            $vendorOrderValidate = $this->model
                            ->where('id', $request->orderId)
                            ->where('order_status', $this->pendingStatus)
                            ->where('vendor_id', 0)->first();

            $vendorOrderAvaliable = $this->orderVendorModel->where('order_id', $request->orderId)->where('vendor_id', $vendorUser->vendor_id)->first();

            $vendorOrderExist = $this->orderVendorModel->where('order_id', $request->orderId)->first();
            if (!$vendorOrderValidate && !$vendorOrderValidate && !$vendorOrderExist || ($vendorOrderValidate && !$vendorOrderAvaliable && $vendorOrderExist)) {
                throw new NotFoundException(trans('message.orderIdNotFound'));
            }

            $confirmPrice = $this->confirmPrice($request->orderId, $vendorUser->vendor_id);

            $transaction = $this->transactionModel->create([
                'reference_id' => $request->orderId,
                'service_id' => $serviceCategoryID,
                'customer_id' => $vendorOrder->customer_id,
                'vendor_id' => $vendorUser->vendor_id,
                'vendor_user_id' => $request->auth_user_id,
                'vehicle' => $request->vehicle,
                'man_power' => $request->manPower,
                'eta' => $request->arrivalTime,
                'status' => config('enums.orderStatus.inProgress'),
                'desire_time' => $request->estDuration,
                'price' => $confirmPrice,
            ]);
            
            $this->orderDetailAccept($request->orderId, $vendorUser->vendor_id);
            $notiOrder = $this->model->where('id', $request->orderId)->first();
            $this->customerNotificationService->sendConfirmOrderNoti($notiOrder, config('enums.notiCategoryId.aircon'));
        }

        if ($serviceCategoryID == $this->houseKeepingId) {
            $getOrderDetail = $this->houseKeepingOrdDetailModel->where('order_id', $request->orderId)->first();
            if (!$getOrderDetail) {
                throw new NotFoundException(trans('message.notFoundMsg'));
            }

            $servicePriceDetail = $this->srvPriceModel->where('service_type_id', $getOrderDetail->service_type_id)->where('vendor_id', $vendorUser->vendor_id)->first();
            if (!$servicePriceDetail) {
                throw new NotFoundException(trans('message.notFoundMsg'));
            }

            if (!$vendorOrder->is_individual) {
                $vendorOrderValidate = $this->model->where('id', $request->orderId)
                                ->where('order_status', $this->pendingStatus)
                                ->where('vendor_id', $vendorUser->vendor_id)->first();
                if (!$vendorOrderValidate) {
                    throw new NotFoundException(trans('message.orderIdNotFound'));
                }

                $transaction = $this->transactionModel->create([
                    'reference_id' => $request->orderId,
                    'service_id' => $request->serviceCategoryId,
                    'customer_id' => $vendorOrder->customer_id,
                    'vendor_id' => $vendorUser->vendor_id,
                    'vendor_user_id' => $request->auth_user_id,
                    'eta' => $request->arrivalTime,
                    'status' => 1,
                    'price' => $getOrderDetail->total_price,
                ]);
            } else {
                $vendorOrderValidate = $this->model->join('order_vendors', 'orders.id', '=', 'order_vendors.order_id')
                            ->where('orders.id', $request->orderId)
                            ->where('order_status', $this->pendingStatus)
                            ->orWhere('order_vendors.order_id', $vendorUser->vendor_id)->first();

                if (!$vendorOrderValidate) {
                    throw new NotFoundException(trans('message.orderIdNotFound'));
                }

                $qtyPrice = $getOrderDetail->duration * $servicePriceDetail->price;
                $final_price = $qtyPrice - ($vendorOrder->point * $this->pricePerPoint);
                $vendorOrder->update(['total_price' => $final_price]);
                $getOrderDetail->update(['total_price' => $final_price]);
                $transaction = $this->transactionModel->create([
                    'reference_id' => $request->orderId,
                    'service_id' => $request->serviceCategoryId,
                    'customer_id' => $vendorOrder->customer_id,
                    'vendor_id' => $vendorUser->vendor_id,
                    'vendor_user_id' => $request->auth_user_id,
                    'eta' => $request->arrivalTime,
                    'desire_time' => $request->estDuration,
                    'status' => 1,
                    'price' => $final_price,
                ]);
            }
            $this->orderDetailAccept($request->orderId, $vendorUser->vendor_id);
            $notiOrder = $this->model->where('id', $request->orderId)->first();
            $this->customerNotificationService->sendConfirmOrderNoti($notiOrder, config('enums.notiCategoryId.housekeeping'));
        }
        return $transaction;
    }

    public function getInprogressOrderData($serviceCategoryId, $orderId, $vendorId)
    {
        return $this->model->where('service_category_id', $serviceCategoryId)->where('id', $orderId)->where('vendor_id', $vendorId)->where('order_status', $this->inProgessStatus)->first();
    }

    public function doneOrder($order, $transaction, $authUserId)
    {
        $order->update(['order_status' => $this->doneStatus]);
        $transaction->update([
            'vendor_user_id' => $authUserId,
            'status' => $this->doneStatus,
        ]);
        $this->updatePointHistory($order->id, $order->vendor_id, $this->inProgessStatus, $order->order_status);
    }

    public function updateRewardPointToOrder($order, $rewardPoint)
    {
        $updateRewardPoint = $order->reward_point + $rewardPoint;
        $order->update(['reward_point' => $updateRewardPoint]);
    }

    public function cancelOrder($serviceCategoryId, $orderId, $request)
    {
        $vendorUser = $this->vendorUsrModel->where('id', $request->auth_user_id)
                                            ->first();

        $getOrder = $this->model->where('service_category_id', $serviceCategoryId)
                                ->where('id', $orderId)
                                ->where('vendor_id', $vendorUser->vendor_id)
                                ->where('order_status', $this->inProgessStatus)
                                ->first();

        if (!$getOrder) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $getTransaction = $this->transactionModel->where('reference_id', $orderId)->where('service_id', $serviceCategoryId)->where('vendor_id', $vendorUser->vendor_id)->first();

        if (!$getTransaction) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $getOrder->update(['order_status' => $this->cancelStatus]);
        $getTransaction->update([
            'vendor_user_id' => $request->auth_user_id,
            'status' => $this->cancelStatus,
        ]);

        PointHistory::create(['order_id' => $orderId, 'vendor_id' => $vendorUser->vendor_id, 'point' => $getOrder->point, 'order_status' => $this->cancelStatus, 'date' => date('Y-m-d')]);

        $getCustomer = $this->customerInfo($getTransaction->customer_id);

        $getCustomer->update(['point' => $getCustomer->point + $getOrder->point]);
    }

    public function confirmPrice($orderId, $vendorId)
    {
        $realPrice = 0;
        $airconDetails = $this->airconOrdDetailModel->where('order_id', $orderId)->get();

        foreach ($airconDetails as $airconDetail) {
            $servicePrice = $this->srvPriceModel->where('service_type_id', $airconDetail->service_type_id)->where('vendor_id', $vendorId)->first();

            if (!$servicePrice) {
                throw new NotFoundException(trans('message.servicePricenotFoundMsg'));
            }

            $airconDetail->update([
                'price' => $servicePrice->price,
                'total_price' => $airconDetail->quantity * $servicePrice->price,
            ]);

            $realPrice += $airconDetail->quantity * $servicePrice->price;
        }

        $finalPrice = $this->calculateDiscountPrice($realPrice, $orderId, $vendorId);

        $order = $this->model->where('id', $orderId)->first();

        $order->update([
            'total_price' => $finalPrice,
        ]);

        return $finalPrice;
    }

    public function updateTransaction($request)
    {
        $vendorUser = $this->vendorUsrModel->where('id', $request->auth_user_id)->first();

        $vendorOrder = $this->model->where('id', $request->orderId)->where('order_status', $this->inProgessStatus)->first();
        if (!$vendorOrder) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $transOrder = $this->transactionModel->where('reference_id', $request->orderId)->first();
        if (!$transOrder) {
            throw new NotFoundException(trans('message.orderIdNotFound'));
        }

        $transaction = $transOrder->update([
            'reference_id' => $request->orderId,
            'service_id' => $request->serviceCategoryId,
            'customer_id' => $vendorOrder->customer_id,
            'vendor_id' => $vendorUser->vendor_id,
            'vendor_user_id' => $request->auth_user_id,
            'vehicle' => $request->vehicle,
            'man_power' => $request->manPower,
            'eta' => $request->arrivalTime,
            'desire_time' => $request->estDuration,
        ]);

        return $transaction;
    }

    public function calculateDiscountPrice($realPrice, $orderId, $vendorId)
    {
        $finalPrice = 0;
        $getPoint = $this->pointHistoryModel->where('order_id', $orderId)->where('vendor_id', $vendorId)->
                    where('order_status', $this->inProgessStatus)->first();

        if (!$getPoint) {
            return $realPrice;
        } else {
            $finalPrice = $realPrice - ($getPoint->point * $this->pricePerPoint);
            $getPoint->update([
                'order_status' => $this->inProgessStatus,
                'vendor_id' => $vendorId,
                'date' => now(),
            ]);

            return $finalPrice;
        }
    }

    public function updatePointHistory($orderId, $vendorId, $toCheckStatus, $orderStatus)
    {
        $pointHistory = $this->pointHistoryModel->where('order_status', $toCheckStatus)->where('order_id', $orderId)->first();

        //return $orderStatus;
        if ($pointHistory) {
            $pointHistory->update([
                'order_status' => $orderStatus,
                'vendor_id' => $vendorId,
                'date' => now(),
            ]);
        }
    }

    public function getOrderByOrderIdCustomerIdStatus($id, $request, $orderStatus)
    {
        $vendorUser = $this->vendorUsrModel->where('id', $request->auth_user_id)->first();

        return $this->model->where('id', $id)->where('vendor_id', $vendorUser->vendor_id)->where('order_status', $orderStatus)->first();
    }

    public function getOrderByOrderIdCustomerId($id, $request)
    {
        $vendorUser = $this->vendorUsrModel->where('id', $request->auth_user_id)->first();

        return $this->model->where('id', $id)->where('vendor_id', $vendorUser->vendor_id)->first();
    }
}
