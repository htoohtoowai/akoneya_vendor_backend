<?php
namespace App\Repositories\VendorServices;
use App\Repositories\BaseRepository;
use App\Models\Service\ServiceCategory;
use App\Models\Service\ServicePrice;
use App\Exceptions\NotFoundException;
use App\User;

class PriceRepository extends BaseRepository
{
    public function __construct(ServicePrice $model, User $vendorUsrModel)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
    }

    public function createPrice($request)
    {
        $vendorUser = $this->vendorUsrModel->where('id',$request->auth_user_id)->first();

        $price = $this->model->create([
            'service_category_id' => $request->serviceCategoryId,
            'service_type_id' =>  $request->serviceTypeId,
            'vendor_id' => $vendorUser->vendor_id,
            'price' => $request->price,
        ]);
        
        return $price;
    }

    public function updatePrice($priceId, $request)
    {
        $vendorUser = $this->vendorUsrModel->where('id',$request->auth_user_id)->first();

        $servicePrice = $this->getBypriceIdAndAuthId($priceId,  $vendorUser->vendor_id);

        if (!$servicePrice) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        
        $servicePrice->update([
            'service_category_id' => $request->serviceCategoryId,
            'service_type_id' =>  $request->serviceTypeId,
            'price' => $request->price,
        ]);
            
        return $this->getBypriceIdAndAuthId($priceId, $vendorUser->vendor_id);
 
    }

    public function deletePrice($priceId, $request)
    {
        $vendorUser = $this->vendorUsrModel->where('id',$request->auth_user_id)->first();

        $servicePrice = $this->getBypriceIdAndAuthId($priceId, $vendorUser->vendor_id);

        if (!$servicePrice) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $servicePrice->delete();
    }

    public function getPaginatedByCategoryId($request, $categoryId, $nextId)
    {
        $vendorUser = $this->vendorUsrModel->where('id',$request->auth_user_id)->first(); 

        $getAll = $this->model->where(function ($query) use ($nextId) {
                    if ($nextId != 0) {
                        $query->where('id', '<=', $nextId);
                    }
                })
            ->where('vendor_id', $vendorUser->vendor_id)
            ->where('service_category_id', $categoryId)
            ->orderBy('id', 'DESC')->limit(10 + 1)->get();

        $totalCount = $getAll->count();

        if ($totalCount > 10) {
            $this->nextId = $getAll[10]->id;
            unset($getAll[$totalCount - 1]);
        }
        else{
            $this->nextId = null;
        }

        return ["result"=>$getAll,"nextId"=>$this->nextId];
    }

    public function checkExistingServicePrice($serviceCategoryId,$serviceTypeId,$vendorId)
    {
        return $this->model->where('service_category_id', $serviceCategoryId)->where('service_type_id', $serviceTypeId)->where('vendor_id', $vendorId)->first();
    }
    public function getPriceByServiceIdAndAuthId($authId,$serviceId)
    {  
        $userInfo = $this->getUserInfo($authId); 

        return $this->model::where('vendor_id',$userInfo->vendor_id)->where('service_category_id',$serviceId)->get();
    }

    public function checkPriceByServiceIdAndAuthId($vendorId, $serviceCategoryId)
    {
        return $this->model::where('vendor_id',$vendorId)->where('service_category_id',$serviceCategoryId)->first();
    }


}