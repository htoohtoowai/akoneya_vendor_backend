<?php
namespace App\Repositories\Aircon;
use App\Repositories\BaseRepository;
use App\Exceptions\NotFoundException;
use App\Models\Order;
use App\Models\Vendors\VendorUser;
use App\Models\Service\ServiceArea;

class OrderRepository extends BaseRepository
{
    public function __construct(Order $model,VendorUser $vendorUsrModel)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->perPage = config('enums.perPage');
        $this->publishStatus = config('enums.publishStatus');
        $this->pendingStatus = config('enums.orderStatus.pending');

    } 

    public function getByOrderStatusAndId($id)
    {
        return $this->model->where('order_status', 0)->where('id', $id)->first();
    }

    public function orderDetailAccept($id , $request)
    {
        $vendorUser = $this->vendorUsrModel->where('id',$request->auth_user_id)->first();

        $vendorOrder = $this->getById($id);

        if (!$vendorOrder) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        
        $vendorOrder->update([
            'order_status' => 1,
            'vendor_id' =>  $vendorUser->vendor_id,
        ]);

        return $this->getById($id);
    }

    public function getOrderListByServiceIdAndAuthId($filter, $request, $serviceCategoryId)
    {  

        $serviceCategory = $this->getServiceCategoryById($serviceCategoryId);

        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $userInfo = $this->getUserInfo($request->auth_user_id); 

        $areas = $this->getSerivceArealistByVendorIdAndServiceId($userInfo->vendor_id, $serviceCategoryId);

        foreach($areas as $area){
            $zones[]  = $area->zone_id;
            $township[] = $area->township_id;
        }

        $nextId = $request->nextId;

        $getAll = Order::filter($filter)
                        ->whereIn('zone_id',$zones)
                        ->whereIn('township_id',$township)
                        ->where('order_status',$this->pendingStatus)
                        ->filter($filter)->where(function ($query) use ($nextId) {
                            if ($nextId != 0) {
                                $query->where('id', '<=', $nextId);
                            }
                        })->orderBy('id', 'DESC')->limit(10 + 1)->get();

        $totalCount = $getAll->count();

        if ($totalCount > 10) {
            $this->nextId = $getAll[10]->id;
            unset($getAll[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ["result"=>$getAll,"nextId"=>$this->nextId];

    }
    public function changeOrderStatus($serviceCategoryId, $orderId, $orderStatus)
    {
        $getOrder = $this->model->where('service_category_id',$serviceCategoryId)->where('id', $orderId)->first();

        if (!$getOrder) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $getOrder->update(['order_status'=> $orderStatus]);

    }


}