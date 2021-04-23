<?php
namespace App\Repositories\Aircon;
use App\Repositories\BaseRepository;
use App\Exceptions\NotFoundException;
use App\Models\Order;
use App\Models\Vendors\VendorUser;

class AcceptedOrderRepository extends BaseRepository
{
    public function __construct(Order $model, VendorUser $vendorUsrModel)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->perPage = config('enums.perPage');
        $this->publishStatus = config('enums.publishStatus');
    } 

    public function getAcceptedOrderListByServiceId($filter, $request, $serviceCategoryId)
    {  

        $serviceCategory = $this->getServiceCategoryById($serviceCategoryId);

        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $userInfo = $this->getUserInfo($request->auth_user_id); 

        $nextId = $request->nextId;

        $getAll = Order::select('id','service_category_id','desire_date','desire_time','zone_id','township_id','customer_id','total_price')
            ->filter($filter)
            ->where('vendor_id',$userInfo->vendor_id)
            ->where('service_category_id',$serviceCategoryId)
            ->where('order_status','!=', 0)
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
  

}