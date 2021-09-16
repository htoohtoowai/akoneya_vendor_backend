<?php

namespace App\Repositories\RiderQueue;

use App\Models\Order;
use App\Repositories\BaseRepository;
use App\User;
use App\Models\Foods\Rider;
use App\Models\Foods\RiderOrder;
use App\Models\Foods\FoodShop;
use Illuminate\Support\Facades\DB;
use App\Services\RiderNotificationService;
use App\Models\RiderQueue\Queue;
use App\Exceptions\NotFoundException;

class RiderQueueRepository extends BaseRepository
{
    public function __construct(Queue $model, User $vendorUsrModel, Rider $riderModel, FoodShop $foodshopModel,RiderOrder $riderOrderModel, RiderNotificationService $riderNotificationService)
    {
        $this->model = $model;
        $this->perPage = config('enums.perPage');
        $this->foodShopCategoryId = config('enums.serviceCategory.foodshop');
        $this->riderModel = $riderModel;
        $this->foodshopModel = $foodshopModel;
        $this->riderOrderModel = $riderOrderModel;
        $this->riderNotificationService = $riderNotificationService;
    }

    public function acceptRiderStatusChange($orderId, $request)
    {
        $queue = $this->model->where('order_id',$orderId)->first();
        if($queue){
            $queue->update([
                'accept_status' => $request->status
            ]);
        }else{
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
    }
}
