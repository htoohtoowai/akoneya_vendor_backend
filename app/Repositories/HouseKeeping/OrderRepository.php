<?php

namespace App\Repositories\HouseKeeping;

use App\Exceptions\NotFoundException;
use App\Models\HousekeepingService\HousekeepingServiceOrderDetail;
use App\Models\Order;
use App\Models\OrderVendor;
use App\Models\PointHistory;
use App\Models\Service\ServicePrice;
use App\Models\Transaction;
use App\Models\Vendors\VendorInformation;
use App\Repositories\BaseRepository;
use App\User;

class OrderRepository extends BaseRepository
{
    public function __construct(Order $model, User $vendorUsrModel, Transaction $transactionModel, HousekeepingServiceOrderDetail $houseKeepingOrdDetailModel, ServicePrice $srvPriceModel, PointHistory $pointHistoryModel, VendorInformation $vendorInformationModel)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->transactionModel = $transactionModel;
        $this->houseKeepingOrdDetailModel = $houseKeepingOrdDetailModel;
        $this->pointHistoryModel = $pointHistoryModel;
        $this->vendorInformationModel = $vendorInformationModel;
        $this->srvPriceModel = $srvPriceModel;
        $this->perPage = config('enums.perPage');
        $this->publishStatus = config('enums.publishStatus');
        $this->pendingStatus = config('enums.orderStatus.pending');
        $this->inProgessStatus = config('enums.orderStatus.inProgress');
        $this->doneStatus = config('enums.orderStatus.done');
        $this->cancelStatus = config('enums.orderStatus.rejected');
        $this->pricePerPoint = config('point.airconservice.price_per_point');
        $this->houseKeepingId = config('enums.houseKeepingId');
        $this->isIndividual = config('enums.isIndividual');
    }

    public function orderInfoById($id, $authUserId)
    {
        $vendorUser = $this->vendorUsrModel->where('id', $authUserId)->first();
        $order = $this->getById($id);

        if ((bool) $order->is_individual) {
            return OrderVendor::where('order_id', $order->id)->where('vendor_id', $vendorUser->vendor_id)->first();
        } else {
            return $this->model->where('id', $id)->where('vendor_id', $vendorUser->vendor_id)->first();
        }
    }

    public function getHouseKeepingOrderStatusAndId($id, $authUserId)
    {
        $order = $this->model->where('id', $id)->where('order_status', $this->pendingStatus)->first();
        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $vendorUser = $this->vendorUsrModel->where('id', $authUserId)->first();

        if ((bool) $order->is_individual) {
            $servicePrice = $order->getServicePrice($order->service_category_id, $order->houseKeepingServiceOrderDetails->service_type_id, $vendorUser->vendor_id);
            $order->total_price = ($servicePrice * $order->houseKeepingServiceOrderDetails->duration) - ($order->point * $this->pricePerPoint);
        }

        return ['result' => $order];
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
    }

    public function updateRewardPointToOrder($order, $rewardPoint)
    {
        $updateRewardPoint = $order->reward_point + $rewardPoint;
        $order->update(['reward_point' => $updateRewardPoint]);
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
                'order_status' => $this->doneStatus,
                'vendor_id' => $vendorId,
                'date' => now(),
            ]);

            return $finalPrice;
        }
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

    public function getHouseKeepingOrderListByServiceIdAndAuthId($filter, $request)
    {
        $userInfo = $this->getUserInfo($request->auth_user_id);
        $surveyStatus = (boolean)$request->surveyStatus;
        $zones=[] ;
        $township=[];
        if (!$surveyStatus) {
            $areas = $this->getSerivceArealistByVendorIdAndServiceId($userInfo->vendor_id, $this->houseKeepingId);

            if ($areas->isEmpty()) {
                return ['result' => [], 'nextId' => null];
            }
    
            foreach ($areas as $area) {
                $zones[] = $area->zone_id;
                $township[] = $area->township_id;
            }
        }
        
        $vendorInformation = $this->vendorInformationModel->where('id', $userInfo->vendor_id)->first();
        $nextId = $request->nextId;
        if ($vendorInformation->is_individual != $this->isIndividual) {
            if (!$surveyStatus) {
                $getAll = Order::filter($filter)
                        ->whereIn('zone_id', $zones)
                        ->whereIn('township_id', $township)
                        ->where('order_status', $this->pendingStatus)
                        ->where('survey_status', config('enums.survey.notSurvey'))
                        ->where('service_category_id', $this->houseKeepingId)
                        ->where('vendor_id', $userInfo->vendor_id)
                        ->filter($filter)->where(function ($query) use ($nextId) {
                            if ($nextId != 0) {
                                $query->where('id', '<=', $nextId);
                            }
                        })->orderBy('id', 'DESC')->limit(10 + 1)->get();
            } else {
                $getAll = Order::filter($filter)
                        ->where('order_status', $this->pendingStatus)
                        ->where('survey_status', '>', config('enums.survey.survey'))
                        ->where('service_category_id', $this->houseKeepingId)
                        ->where('vendor_id', $userInfo->vendor_id)
                        ->filter($filter)->where(function ($query) use ($nextId) {
                            if ($nextId != 0) {
                                $query->where('id', '<=', $nextId);
                            }
                        })->orderBy('id', 'DESC')->limit(10 + 1)->get();
            }
        } else {
            if (!$surveyStatus) {
                $getAll = Order::filter($filter)
                            ->select('orders.id', 'orders.customer_id', 'orders.zone_id', 'orders.township_id', 'orders.desire_date', 'orders.desire_time', 'orders.total_price', 'orders.point')
                            ->join('order_vendors', 'orders.id', '=', 'order_vendors.order_id')
                            ->whereIn('zone_id', $zones)
                            ->whereIn('township_id', $township)
                            ->where('survey_status', config('enums.survey.notSurvey'))
                            ->where('order_status', $this->pendingStatus)
                            ->where('orders.service_category_id', $this->houseKeepingId)
                            ->where('order_vendors.vendor_id', $userInfo->vendor_id)
                            ->filter($filter)->where(function ($query) use ($nextId) {
                                if ($nextId != 0) {
                                    $query->where('orders.id', '<=', $nextId);
                                }
                            })->orderBy('orders.id', 'DESC')->limit(10 + 1)->get();
            } else {
                $getAll = Order::filter($filter)
                            ->select('orders.id', 'orders.customer_id', 'orders.zone_id', 'orders.township_id', 'orders.desire_date', 'orders.desire_time', 'orders.total_price', 'orders.point')
                            ->join('order_vendors', 'orders.id', '=', 'order_vendors.order_id')
                            ->where('survey_status', '>', config('enums.survey.survey'))
                            ->where('order_status', $this->pendingStatus)
                            ->where('orders.service_category_id', $this->houseKeepingId)
                            ->where('order_vendors.vendor_id', $userInfo->vendor_id)
                            ->filter($filter)->where(function ($query) use ($nextId) {
                                if ($nextId != 0) {
                                    $query->where('orders.id', '<=', $nextId);
                                }
                            })->orderBy('orders.id', 'DESC')->limit(10 + 1)->get();
            }
            $this->estimatePrice($getAll, $userInfo->vendor_id);
        }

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
            $qtyPrice = $getOrderDetail->duration * ($servicePriceDetail->price ?? 0);
            $order->total_price = $qtyPrice - ($order->point * $this->pricePerPoint);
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
}
