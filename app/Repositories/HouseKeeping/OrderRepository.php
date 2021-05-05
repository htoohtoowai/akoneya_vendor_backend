<?php
namespace App\Repositories\HouseKeeping;
use App\Repositories\BaseRepository;
use App\Exceptions\NotFoundException;
use App\Models\Order;
use App\User;
use App\Models\Service\ServiceArea;
use App\Models\Service\ServicePrice;
use App\Models\Transaction;
use App\Models\Aircon\AirconOrderDetail;
use App\Models\PointHistory;


class OrderRepository extends BaseRepository
{
    public function __construct(Order $model,User $vendorUsrModel, Transaction $transactionModel,AirconOrderDetail $airconOrdDetailModel,ServicePrice $srvPriceModel,PointHistory $pointHistoryModel)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->transactionModel = $transactionModel;
        $this->airconOrdDetailModel = $airconOrdDetailModel;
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
        return $this->model->where('order_status', $this->pendingStatus)->where('id', $id)->first();
    }

}