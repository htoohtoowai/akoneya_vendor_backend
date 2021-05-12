<?php
namespace App\Repositories\HouseKeeping;

use App\Repositories\BaseRepository;
use App\Exceptions\NotFoundException;
use App\Models\Order;
use App\Models\OrderVendor;
use App\User;
use App\Models\Service\ServiceArea;
use App\Models\Transaction;
use App\Models\HousekeepingService\HousekeepingServiceOrderDetail;
use App\Models\PointHistory;

class OrderRepository extends BaseRepository
{
    public function __construct(Order $model, User $vendorUsrModel, Transaction $transactionModel, HousekeepingServiceOrderDetail $houseKeepingOrdDetailModel, PointHistory $pointHistoryModel)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->transactionModel = $transactionModel;
        $this->houseKeepingOrdDetailModel = $houseKeepingOrdDetailModel;
        $this->pointHistoryModel = $pointHistoryModel;
        $this->perPage = config('enums.perPage');
        $this->publishStatus = config('enums.publishStatus');
        $this->pendingStatus = config('enums.orderStatus.pending');
        $this->inProgessStatus = config('enums.orderStatus.inProgress');
        $this->doneStatus = config('enums.orderStatus.done');
        $this->cancelStatus = config('enums.orderStatus.rejected');
        $this->pricePerPoint = config('point.airconservice.price_per_point');
    }
    public function orderInfoById($id, $authUserId)
    {
        $order = $this->getById($id);
      
        if ((boolean)$order->is_individual) {
            return OrderVendor::where('order_id', $order->id)->where('vendor_id', $authUserId)->first();
        } else {
            return $this->model->where('id', $id)->where('vendor_id', $authUserId)->first();
        }
    }

    public function getHouseKeepingOrderStatusAndId($id, $authUserId)
    {
        $order = $this->getById($id);

        if ((boolean)$order->is_individual) {
            $servicePrice = $order->getServicePrice($order->service_category_id, $order->houseKeepingServiceOrderDetails->service_type_id, $authUserId);
            $order->total_price = ($servicePrice*$order->houseKeepingServiceOrderDetails->duration)- ($order->houseKeepingServiceOrderDetails->point* $this->pricePerPoint);
        }
        
        return ["result"=>$order];
    }

    public function doneOrder($serviceCategoryId, $orderId, $request)
    {
        $vendorUser = $this->vendorUsrModel->where('id', $request->auth_user_id)->first();
        $getOrder = $this->model->where('service_category_id', $serviceCategoryId)->where('id', $orderId)->where('vendor_id', $vendorUser->vendor_id)->
                    where('order_status', $this->inProgessStatus)->first();

        if (!$getOrder) {
            throw new NotFoundException(trans('message.orderIdNotFound'));
        }

        $getTransaction = $this->transactionModel->where('reference_id', $orderId)->where('service_id', $serviceCategoryId)->where('vendor_id', $vendorUser->vendor_id)->first();

        if (!$getTransaction) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
    
        $getOrder->update(['order_status'=> $this->doneStatus]);
        $getTransaction->update([
            'vendor_user_id' => $request->auth_user_id,
            'status'=> $this->doneStatus,
        ]);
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
}
