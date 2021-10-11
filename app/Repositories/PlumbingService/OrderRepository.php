<?php

namespace App\Repositories\PlumbingService;

use App\Exceptions\NotFoundException;
use App\Models\Order;
use App\Models\OrderVendor;
use App\Models\PlumbingService\PlumbingServiceOrderDetails;
use App\Models\PointHistory;
use App\Models\Service\ServicePrice;
use App\Models\Transaction;
use App\Repositories\BaseRepository;
use App\Services\CustomerNotificationService;
use App\User;

class OrderRepository extends BaseRepository
{
    public function __construct(Order $model, User $vendorUsrModel, Transaction $transactionModel, PlumbingServiceOrderDetails $plumbingServiceOrdDetailModel, ServicePrice $srvPriceModel, PointHistory $pointHistoryModel, OrderVendor $orderVendorModel, CustomerNotificationService $customerNotificationService)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->transactionModel = $transactionModel;
        $this->srvPriceModel = $srvPriceModel;
        $this->pointHistoryModel = $pointHistoryModel;
        $this->plumbingServiceOrdDetailModel = $plumbingServiceOrdDetailModel;
        $this->orderVendorModel = $orderVendorModel;
        $this->perPage = config('enums.perPage');
        $this->publishStatus = config('enums.publishStatus');
        $this->pendingStatus = config('enums.orderStatus.pending');
        $this->inProgessStatus = config('enums.orderStatus.inProgress');
        $this->doneStatus = config('enums.orderStatus.done');
        $this->cancelStatus = config('enums.orderStatus.rejected');
        $this->plumbingServiceId = config('enums.serviceCategory.plumbing');
        $this->customerNotificationService = $customerNotificationService;
    }

    public function getOrderList($filter, $nextId, $zones, $township, $orderVendorInfo, $surveyStatus)
    {
        return Order::filter($filter)->where(function ($query) use ($nextId, $zones, $township, $orderVendorInfo, $surveyStatus) {
            if ($nextId != 0) {
                $query->where('id', '<=', $nextId);
            }

            $query->where('service_category_id', $this->plumbingServiceId);

            if (count($orderVendorInfo) != 0) {
                $query->where(function ($q) use ($orderVendorInfo) {
                    $q->whereIn('id', $orderVendorInfo);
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

        // Order Confirm For Water and Plaming Service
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
        $this->customerNotificationService->sendConfirmOrderNoti($notiOrder, config('enums.notiCategoryId.plumbing'));

        return $transaction;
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

    public function confirmPrice($orderId, $vendorId)
    {
        $realPrice = 0;
        $plumbing_details = $this->plumbingServiceOrdDetailModel->where('order_id', $orderId)->get();

        foreach ($plumbing_details as $plumbing_detail) {
            $servicePrice = $this->srvPriceModel->where('service_type_id', $plumbing_detail->service_type_id)->where('vendor_id', $vendorId)->first();

            if (!$servicePrice) {
                throw new NotFoundException(trans('message.servicePricenotFoundMsg'));
            }

            $plumbing_detail->update([
                'price' => $servicePrice->price,
            ]);

            $realPrice += $servicePrice->price;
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

    public function getByIdWhenOrderStatusInProgess($id)
    {
        return $this->model->where('order_status', 0)->where('id', $id)->first();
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

    public function getOrderVendorInfo($vendorId)
    {
        return $this->orderVendorModel->where('vendor_id', $vendorId)->where('service_category_id', $this->plumbingServiceId)->pluck('order_id');
    }

    public function cancelOrder($orderId, $request)
    {
        $vendorUser = $this->vendorUsrModel->where('id', $request->auth_user_id)
                                            ->first();

        $getOrder = $this->model->where('service_category_id', $this->plumbingServiceId)
                                            ->where('id', $orderId)
                                            ->where('vendor_id', $vendorUser->vendor_id)
                                            ->where('order_status', $this->inProgessStatus)
                                            ->first();

        if (!$getOrder) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $getTransaction = $this->transactionModel->where('reference_id', $orderId)
                                                ->where('service_id', $this->plumbingServiceId)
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
}
