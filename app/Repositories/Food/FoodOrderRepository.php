<?php

namespace App\Repositories\Food;

use App\Models\Order;
use App\Repositories\BaseRepository;
use App\User;
use App\Models\Foods\Rider;
use App\Models\Foods\RiderOrder;
use App\Models\Foods\FoodShop;
use Illuminate\Support\Facades\DB;
use App\Services\RiderNotificationService;
use App\Models\RiderQueue\Queue;
use Carbon\Carbon;

class FoodOrderRepository extends BaseRepository
{
    public function __construct(Order $model, User $vendorUsrModel, Rider $riderModel, FoodShop $foodshopModel,RiderOrder $riderOrderModel, RiderNotificationService $riderNotificationService)
    {
        $this->model = $model;
        $this->perPage = config('enums.perPage');
        $this->foodShopCategoryId = config('enums.serviceCategory.foodshop');
        $this->riderModel = $riderModel;
        $this->foodshopModel = $foodshopModel;
        $this->riderOrderModel = $riderOrderModel;
        $this->riderNotificationService = $riderNotificationService;
    }

    public function getAllFoodOrder($foodOrderFilter, $request, $nextId)
    {
        $userInfo = $this->getUserInfo($request->auth_user_id);

        $getAll = $this->model->filter($foodOrderFilter)->where(function ($query) use ($nextId, $request) {
            if ($nextId != 0) {
                $query->where('id', '<=', $nextId);
            }
            if ($request->orderStatus != null && $request->orderStatus != 'null') {
                $query->where('order_status', $request->orderStatus);
            }
        })
        ->where('vendor_id', $userInfo->vendor_id)
        ->where('service_category_id', $this->foodShopCategoryId)
        ->orderBy('id', 'DESC')
        ->limit($this->perPage + 1)
        ->get();

        $totalCount = $getAll->count();

        if ($totalCount > $this->perPage) {
            $this->nextId = $getAll[$this->perPage]->id;
            unset($getAll[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ['result' => $getAll, 'nextId' => $this->nextId];
    }

    public function getOrder($id, $authId)
    {
        return $this->model->where('id', $id)->where('vendor_id', $authId)->first();
    }

    public function getPendingOrder($id, $authId)
    {
        return $this->model->where('id', $id)->where('order_status', config('enums.orderStatus.pending'))->where('vendor_id', $authId)->first();
    }

    public function getInprogressOrder($id, $authId)
    {
        return $this->model->where('id', $id)->where('order_status', config('enums.orderStatus.inProgress'))->where('vendor_id', $authId)->first();
    }

    public function getInprogressOrderAndArrivedRider($id, $authId)
    {
        return $this->model->where('id', $id)->where('order_status', config('enums.orderStatus.inProgress'))->orWhere('order_status', config('enums.orderStatus.arrivedAtShop'))->where('vendor_id', $authId)->first();
    }

    public function getFinishCookOrder($id, $authId)
    {
        return $this->model->where('id', $id)->where('order_status', config('enums.orderStatus.finishCook'))->orWhere('order_status', config('enums.orderStatus.arrivedAtShop'))->where('vendor_id', $authId)->first();
    }

    public function getRider($order, $authId)
    {
        $foodShop = $this->foodshopModel->where('vendor_id', $authId)->first();
        $this->updateQueue($order, $authId);
        $riders = $this->riderModel->select('riders.*', DB::raw('6371 * acos(cos(radians('.$foodShop->lat.')) * cos(radians(riders.lat)) 
                * cos(radians(riders.long) - radians('.$foodShop->long.')) 
                + sin(radians('.$foodShop->lat.')) 
                * sin(radians(riders.lat))) AS distance'))
                ->having('distance', '<=', 100)
                ->where('status',0)
                ->get();

        if(!$riders)
        {
            return response()->json([
                'result' => null,
                'statusCode' => config('http_status.success'),
                'message'=> trans('message.riderNotFound'),
            ], config('http_status.success'));
        }

        $riderIds = $riders->pluck('id');
        
        $riderOrders = $this->riderOrderModel->whereIn('rider_id',$riderIds)
                ->whereDate('created_at', '=', date('Y-m-d'))
                ->get();

        $riderOrdersRiderIds= $riderOrders->where('order_id',$order->id)->where('order_status','<>',2)->pluck('rider_id');
        $availbleRider = $riderIds->diff($riderOrdersRiderIds);;
        if($availbleRider){
            $notiRiderId =$availbleRider->random();
            $notiRider = $this->riderModel->select('riders.*', DB::raw('6371 * acos(cos(radians('.$foodShop->lat.')) * cos(radians(riders.lat)) 
            * cos(radians(riders.long) - radians('.$foodShop->long.')) 
            + sin(radians('.$foodShop->lat.')) 
            * sin(radians(riders.lat))) AS distance'))
            ->having('distance', '<=', 100)
            ->where('id', $notiRiderId )
            ->first();

            $this->riderNotificationService->sendRiderNoti($notiRider,$order,$authId,$foodShop);
        }else{

            $notiRiderId =$riderOrders->countBy('rider_id')->sort()->keys()->first();
            $notiRider = $this->riderModel->select('riders.*', DB::raw('6371 * acos(cos(radians('.$foodShop->lat.')) * cos(radians(riders.lat)) 
            * cos(radians(riders.long) - radians('.$foodShop->long.')) 
            + sin(radians('.$foodShop->lat.')) 
            * sin(radians(riders.lat))) AS distance'))
            ->having('distance', '<=', 100)
            ->where('id', $notiRiderId )
            ->first();

            $this->riderNotificationService->sendRiderNoti($notiRider,$order,$authId,$foodShop);

        }

    }

    public function assignRider()
    {
        $queues = Queue::where('updated_at','<=',Carbon::now()->subMinutes(3)->toDateTimeString())->get();
        foreach($queues as $queue){
            if($queue->accept_status==0){ 
                $this->getRider($this->getById($queue->order_id),$queue->vendor_id);
            }
        }
    }

    public function updateQueue($order,$vendorId)
    {
        $queue = Queue::where('order_id',$order->id)->first();
        if(!$queue){
            Queue::insert([
                'order_id' => $order->id,
                'vendor_id' => $vendorId,
                'accept_status' => 0,
                'updated_at' => now()
            ]);
        }else{
            $queue->update([
                'updated_at' => now()
            ]);
        }
    }

    public function getArrivedRider($orderId)
    {
        return $this->riderOrderModel->where('order_id',$orderId)->first();
    }

    public function getDoneOrderByDate($request,$vendor)
    {
        return $this->model->where('vendor_id',$vendor->vendor_id)
                    ->where(function ($query) use ($request){
                        if($request->filterStatus == config('enums.foodShop.reportFilterStatus.today')){
                            $query->whereDate('created_at',Carbon::today());
                        }elseif($request->filterStatus == config('enums.foodShop.reportFilterStatus.weekly')){
                            $query->whereBetween('created_at',[Carbon::now()->startOfWeek(),Carbon::now()->endOfWeek()]);
                        }
                        elseif($request->filterStatus == config('enums.foodShop.reportFilterStatus.monthly')){
                            $query->whereBetween('created_at',[Carbon::now()->startOfMonth(),Carbon::now()->endOfMonth()]);
                        }
                        else{
                            $query->whereBetween('created_at',[Carbon::now()->startOfYear(),Carbon::now()->endOfYear()]);
                        }

                        $query->where('order_status',config('enums.orderStatus.done'));
                        $query->orWhere('order_status',config('enums.orderStatus.completeDelivered'));
                        $query->orWhere('order_status',config('enums.orderStatus.close'));
                    })
                    ->pluck('id')
                    ->toArray();
                           
    }
}
