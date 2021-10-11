<?php

namespace App\Repositories\ElectricalService;

use App\Exceptions\NotFoundException;
use App\Models\ElectricalService\ElectricalServiceOrderDetails;
use App\Models\Order;
use App\Models\OrderVendor;
use App\Models\PointHistory;
use App\Repositories\BaseRepository;
use App\Models\Service\ServiceArea;
use App\Models\Service\ServicePrice;
use App\Models\Service\ServiceType;
use App\Models\Service\SubServiceCategory;
use App\Models\Transaction;
use App\Models\Quotation;
use App\Services\CustomerNotificationService;
use App\User;
use App\Filters\ElectricalService\DateFilter;

class OrderRepository extends BaseRepository
{
    public function __construct(Order $model, ElectricalServiceOrderDetails $electricalOrderDetails, User $vendorUsrModel, Transaction $transactionModel, PointHistory $pointHistoryModel, OrderVendor $orderVendorModel, ServicePrice $srvPriceModel, ServiceType $srvTypeModel, SubServiceCategory $subServiceCategoryModel, CustomerNotificationService $customerNotificationService)
    {
        $this->model = $model;
        $this->electricalOrderDetails = $electricalOrderDetails;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->transactionModel = $transactionModel;
        $this->pointHistoryModel = $pointHistoryModel;
        $this->orderVendorModel = $orderVendorModel;
        $this->srvPriceModel = $srvPriceModel;
        $this->srvTypeModel = $srvTypeModel;
        $this->subServiceCategoryModel = $subServiceCategoryModel;
        $this->customerNotificationService = $customerNotificationService;
        $this->electricServiceCategoryId = config('enums.serviceCategory.electrical');
        $this->publishStatus = config('enums.publishStatus');
        $this->pendingStatus = config('enums.orderStatus.pending');
        $this->inProgessStatus = config('enums.orderStatus.inProgress');
        $this->doneStatus = config('enums.orderStatus.done');
        $this->cancelStatus = config('enums.orderStatus.rejected');
        $this->pricePerPoint = config('point.electricalservice.price_per_point');
        $this->electricalServiceId = config('enums.serviceCategory.electrical');
        $this->perPage = config('enums.perPage');
    }

    public function getPendingOrderById($id)
    {
        return $this->model->where('order_status', $this->pendingStatus)->where('id', $id)->first();
    }

    public function getAreaByOrderId($order, $vendorId)
    {
        return ServiceArea::where('zone_id', $order->zone_id)->where('township_id', $order->township_id)->where('vendor_id', $vendorId)->first();
    }

    public function getByOrderId($id)
    {
        return $this->model->where('id', $id)->first();
    }

    public function getOrderVendorInfo($vendorId)
    {
        return $this->orderVendorModel->where('vendor_id', $vendorId)->where('service_category_id', $this->electricalServiceId)->pluck('order_id');
    }

    public function getOrderList($filter, $nextId = 0, $zones, $township, $orderVendorInfo, $isIndividual, $surveyStatus)
    {
        return Order::filter($filter)->where(function ($query) use ($nextId, $zones, $township, $orderVendorInfo, $isIndividual, $surveyStatus) {
            if ($nextId != 0) {
                $query->where('id', '<=', $nextId);
            }

            $query->where('service_category_id', $this->electricalServiceId);

            if (count($orderVendorInfo) != 0) {
                $query->where(function ($q) use ($orderVendorInfo) {
                    $q->whereIn('id', $orderVendorInfo);
                    $q->where('vendor_id', 0);
                    $q->orWhere('order_status', $this->pendingStatus);
                });
            }
            $query->where('vendor_id', 0);
            $query->where('order_status', $this->pendingStatus);
            $query->where('is_individual', $isIndividual);
            if (!$surveyStatus) {
                $query->where('survey_status', config('enums.survey.notSurvey'));
                $query->whereIn('zone_id', $zones);
                $query->whereIn('township_id', $township);
            } else {
                $query->where('survey_status', '>', config('enums.survey.survey'));
            }
        })->orderBy('id', 'DESC')->limit($this->perPage + 1)->get();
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
        
        // Order Confirm For Electrical Service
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
            'service_id' => $request->serviceCategoryId,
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
        $this->customerNotificationService->sendConfirmOrderNoti($notiOrder, config('enums.notiCategoryId.electrical')); 
        return $transaction;
    }

    public function updatePointHistory($orderId, $vendorId, $toCheckStatus, $orderStatus)
    {
        $pointHistory = $this->pointHistoryModel->where('order_status', $toCheckStatus)->where('order_id', $orderId)->first();
        if ($pointHistory) {
            $pointHistory->update([
                'order_status' => $orderStatus,
                'vendor_id' => $vendorId,
                'date' => now(),
            ]);
        }
    }

    public function confirmPrice($orderId, $vendorId)
    {
        $realPrice = 0;
        $electricalDetails = $this->electricalOrderDetails->where('order_id', $orderId)->get();

        foreach ($electricalDetails as $electricalDetail) {
            $servicePrice = $this->srvPriceModel->where('service_type_id', $electricalDetail->service_type_id)->where('vendor_id', $vendorId)->first();

            if (!$servicePrice) {
                throw new NotFoundException(trans('message.servicePricenotFoundMsg'));
            }

            $electricalDetail->update([
                'price' => $servicePrice->price,
                'total_price' => $electricalDetail->quantity * $servicePrice->price,
            ]);

            $realPrice += $electricalDetail->quantity * $servicePrice->price;
        }

        $finalPrice = $this->calculateDiscountPrice($realPrice, $orderId, $vendorId);
        
        $order = $this->model->where('id', $orderId)->first();

        $order->update([
            'total_price' => $finalPrice,
        ]);

        return $finalPrice;
    }

    public function calculateDiscountPrice($realPrice, $orderId, $vendorId)
    {
        $finalPrice = 0;
        $getPoint = $this->pointHistoryModel->where('order_id', $orderId)
                                            ->where('vendor_id', $vendorId)
                                            ->where('order_status', $this->inProgessStatus)
                                            ->first();
       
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

    public function orderDetailAccept($id, $vendorId)
    {
        $vendorOrder = $this->model->where('order_status', 0)->where('id', $id)->first();
       
        if (!$vendorOrder) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $vendorOrder->update([
            'order_status' => 1,
            'vendor_id' => $vendorId,
        ]);

        return $this->getById($id);
    }

    public function cancelOrder($orderId, $request)
    {
        $vendorUser = $this->vendorUsrModel->where('id', $request->auth_user_id)
                                            ->first();
        
        $getOrder = $this->model->where('service_category_id', $this->electricServiceCategoryId)
                                            ->where('id', $orderId)
                                            ->where('vendor_id', $vendorUser->vendor_id)
                                            ->where('order_status', $this->inProgessStatus)
                                            ->first();

        if (!$getOrder) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $getTransaction = $this->transactionModel->where('reference_id', $orderId)
                                                ->where('service_id', $this->electricServiceCategoryId)
                                                ->where('vendor_id', $vendorUser->vendor_id)
                                                ->first();

        if (!$getTransaction) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        // Cancel Order Status
        $getOrder->update(['order_status' => $this->cancelStatus]);
     
        $getTransaction->update([
            'vendor_user_id' => $request->auth_user_id,
            'status' => $this->cancelStatus,
        ]);

        PointHistory::create(['order_id' => $orderId, 'vendor_id' => $vendorUser->vendor_id, 'point' => $getOrder->point, 'order_status' => $this->cancelStatus, 'date' => date('Y-m-d')]);

        $getCustomer = $this->customerInfo($getTransaction->customer_id);

        $getCustomer->update(['point' => $getCustomer->point + $getOrder->point]);
    }

    public function checkOrderAvailable($request)
    {
        return $this->model->where('vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
                            ->where('id', $request->orderId)
                            ->where('order_status', $this->inProgessStatus)
                            ->first();
    }

    public function doneOrder($order, $transaction, $authUserId)
    {
        $order->update(['order_status' => $this->doneStatus]);
        $transaction->update([
            'vendor_user_id' => $authUserId,
            'status' => $this->doneStatus,
        ]);
    }

    public function updateRewardPointToOrder($order, $rewardPoint)
    {
        $updateRewardPoint = $order->reward_point + $rewardPoint;
        $order->update(['reward_point' => $updateRewardPoint]);
    }

    public function checkVoucherDetailServiceTypeAvailable($voucher, $isIndividual)
    {
        $serviceType = $this->srvTypeModel->where('id', $voucher['serviceTypeId'])->where('service_category_id', $this->electricalServiceId)->first();
        if ($serviceType) {
            return $this->subServiceCategoryModel->where('id', $serviceType->sub_service_category_id)->where('is_individual', $isIndividual)->first();
        }
        return null;
    }
}
