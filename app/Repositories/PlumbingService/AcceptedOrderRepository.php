<?php
namespace App\Repositories\PlumbingService;

use App\Repositories\BaseRepository;
use App\Exceptions\NotFoundException;
use App\Models\Order;
use App\User;
use App\Models\PlumbingService\PlumbingServiceOrderDetails;

class AcceptedOrderRepository extends BaseRepository
{
    public function __construct(Order $model, User $vendorUsrModel)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->perPage = config('enums.perPage');
        $this->publishStatus = config('enums.publishStatus');
        $this->pendingStatus = config('enums.orderStatus.pending');
        $this->inProgressStatus = config('enums.orderStatus.inProgress');
        $this->doneStatus = config('enums.orderStatus.done');
        $this->rejectedStatus = config('enums.orderStatus.rejected');
        $this->cancelledStatus = config('enums.orderStatus.cancelled');
    }

    public function getAcceptedOrderListByServiceId($filter, $request, $serviceCategoryId)
    {
        $serviceCategory = $this->getServiceCategoryById($serviceCategoryId);

        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $userInfo = $this->getUserInfo($request->auth_user_id);

        $nextId = $request->nextId;

        $getOrderStatus = [$this->inProgressStatus,$this->doneStatus,$this->rejectedStatus];
       
        $getAll = Order::select(
            'orders.id',
            'orders.customer_id',
            'orders.order_status',
            'orders.desire_date',
            'orders.desire_time',
            'orders.zone_id',
            'orders.township_id',
            'orders.total_price',
            'client_users.name'
        )
                        ->join('client_users', 'client_users.id', '=', 'orders.customer_id')
                        ->where('orders.vendor_id', $userInfo->vendor_id)
                        ->where('orders.service_category_id', $serviceCategoryId)
                        ->whereIn('orders.order_status', $getOrderStatus)
                        ->filter($filter)->where(function ($query) use ($nextId) {
                            if ($nextId != 0) {
                                $query->where('orders.id', '<=', $nextId);
                            }
                        })->orderBy('orders.id', 'DESC')->limit(10 + 1)->get();

        $totalCount = $getAll->count();

        if ($totalCount > 10) {
            $this->nextId = $getAll[10]->id;
            unset($getAll[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ["result"=>$getAll,"nextId"=>$this->nextId];
    }
  
    public function getOrderDetails($request, $serviceCategoryId)
    {
        $serviceCategory = $this->getServiceCategoryById($serviceCategoryId);

        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $userInfo = $this->getUserInfo($request->auth_user_id);
        
        $getOrderStatus = [$this->inProgressStatus,$this->doneStatus,$this->rejectedStatus];

        $order = Order::where('vendor_id', $userInfo->vendor_id)
                    ->where('service_category_id', $serviceCategoryId)
                    ->whereIn('order_status', $getOrderStatus)
                    ->where('id', $request->orderId)
                    ->first();

        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $serviceDetails = PlumbingServiceOrderDetails::where('order_id', $order->id)->get();

        return ["order"=>$order,"serviceDetail"=>$serviceDetails];
    }
    public function getHouseKeepingServiceOrderDetailById($request, $serviceCategoryId)
    {
        $userInfo = $this->getUserInfo($request->auth_user_id);
        $getOrderStatus = [$this->inProgressStatus,$this->doneStatus,$this->rejectedStatus];
        $order = $this->model->where('vendor_id', $userInfo->vendor_id)
                    ->where('service_category_id', $serviceCategoryId)
                    ->whereIn('order_status', $getOrderStatus)
                    ->where('id', $request->orderId)
                    ->first();
        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        return $order;
    }
}
