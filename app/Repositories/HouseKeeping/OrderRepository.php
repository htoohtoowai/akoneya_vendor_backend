<?php
namespace App\Repositories\HouseKeeping;
use App\Repositories\BaseRepository;
use App\Exceptions\NotFoundException;
use App\Models\Order;
use App\User;
use App\Models\Service\ServiceArea;
use App\Models\Service\ServicePrice;
use App\Models\Transaction;
use App\Models\HousekeepingService\HousekeepingServiceOrderDetail;
use App\Models\PointHistory;


class OrderRepository extends BaseRepository
{
    public function __construct(Order $model,User $vendorUsrModel, Transaction $transactionModel,HousekeepingServiceOrderDetail $houseKeepingOrdDetailModel,ServicePrice $srvPriceModel,PointHistory $pointHistoryModel)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->transactionModel = $transactionModel;
        $this->houseKeepingOrdDetailModel = $houseKeepingOrdDetailModel;
        $this->srvPriceModel = $srvPriceModel;
        $this->pointHistoryModel = $pointHistoryModel;
        $this->perPage = config('enums.perPage');
        $this->publishStatus = config('enums.publishStatus');
        $this->pendingStatus = config('enums.orderStatus.pending');
        $this->inProgessStatus = config('enums.orderStatus.inProgress');
        $this->doneStatus = config('enums.orderStatus.done');
        $this->cancelStatus = config('enums.orderStatus.rejected');
        $this->pricePerPoint = config('point.airconservice.price_per_point');

    } 

    public function getHouseKeepingOrderStatusAndId($id)
    {
        $getOrderDetail =  $this->houseKeepingOrdDetailModel->where('order_id',$id)->first();
        if (!$getOrderDetail) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $servicePriceDetail = $this->srvPriceModel->where('service_type_id',$getOrderDetail->service_type_id)->first();
        if (!$servicePriceDetail) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $orderDetail = $this->model->where('order_status', $this->pendingStatus)->where('id', $id)->first();
        $qtyPrice = $getOrderDetail->duration * $servicePriceDetail->price;
        $finalPrice = $qtyPrice - ($orderDetail->point * $this->pricePerPoint);
        $orderDetail->total_price = $finalPrice;
        // dd($total_price);
        return ["result"=>$orderDetail];

    }

    public function doneOrder($serviceCategoryId, $orderId, $request)
    {
        $vendorUser = $this->vendorUsrModel->where('id',$request->auth_user_id)->first();
        $getOrder = $this->model->where('service_category_id',$serviceCategoryId)->where('id', $orderId)->where('vendor_id',$vendorUser->vendor_id)->
                    where('order_status', $this->inProgessStatus)->first();

        if (!$getOrder) {
            throw new NotFoundException(trans('message.orderIdNotFound'));
        }

        $getTransaction = $this->transactionModel->where('reference_id',$orderId)->where('service_id', $serviceCategoryId)->where('vendor_id',$vendorUser->vendor_id)->first();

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
        $getPoint = $this->pointHistoryModel->where('order_id', $orderId)->where('vendor_id',$vendorId)->
                    where('order_status', $this->inProgessStatus)->first();

        if (!$getPoint) {
            return $realPrice;
        }else{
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