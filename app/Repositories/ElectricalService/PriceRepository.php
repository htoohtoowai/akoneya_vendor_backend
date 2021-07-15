<?php
namespace App\Repositories\ElectricalService;

use App\Repositories\BaseRepository;
use App\Models\Service\ServicePrice;
use App\Models\Service\ServiceType;
use App\Models\Service\SubServiceCategory;

use App\User;

class PriceRepository extends BaseRepository
{
    public function __construct(ServicePrice $model, User $vendorUsrModel, ServiceType $serviceTypeModel, SubServiceCategory $subServiceCategoryModel)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->serviceTypeModel = $serviceTypeModel;
        $this->subServiceCategoryModel = $subServiceCategoryModel;
        $this->electricalServiceCategoryId = config('enums.serviceCategory.electrical');
    }

    public function checkAvailableServiceCategoryId($serviceCategoryId)
    {
        return $this->subServiceCategoryModel->find($serviceCategoryId);
    }

    public function checkVendorType($userId)
    {
        return $this->isIndividual($this->getUserInfo($userId)->vendor_id);
    }

    public function checkAvailableServiceTypeWithServiceCategory($serviceCategoryId, $serviceTypeId)
    {
        return $this->serviceTypeModel->where('sub_service_category_id', $serviceCategoryId)->where('id', $serviceTypeId)->first();
    }

    public function checkServicePrice($serviceTypeId, $userId)
    {
        return $this->model->where('service_category_id', $this->electricalServiceCategoryId)->where('service_type_id', $serviceTypeId)->where('vendor_id', $this->getUserInfo($userId)->vendor_id)->first();
    }

    public function checkServicePriceWithId($serviceTypeId, $userId, $priceId)
    {
        return $this->model->where('id', $priceId)->where('service_category_id', $this->electricalServiceCategoryId)->where('service_type_id', $serviceTypeId)->where('vendor_id', $this->getUserInfo($userId)->vendor_id)->first();
    }

    public function checkAvailablePrice($request, $priceId)
    {
        return $this->model->where('id', $priceId)->where('vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)->first();
    }

    public function createPrice($request, $serviceTypeId, $vendor_id)
    {
        $price = $this->model->create([
            'service_category_id' => $this->electricalServiceCategoryId,
            'service_type_id' =>  $serviceTypeId,
            'vendor_id' => $this->getUserInfo($vendor_id)->vendor_id,
            'price' => $request->price,
        ]);
        $price->subservicecategory = $this->getSubserviceCategoryByPrice($price->service_type_id);
        return $price;
    }

    public function updatePrice($priceId, $request, $serviceTypeId)
    {
        $price = $this->model->find($priceId);
        // dd($price->toArray());
        $price->update([
            'service_type_id' =>  $serviceTypeId,
            'service_category_id' => $this->electricalServiceCategoryId,
            'price' => $request->price,
        ]);
        
        $price->subservicecategory = $this->getSubserviceCategoryByPrice($price->service_type_id);
        return $price;
    }

    public function deletePrice($priceId)
    {
        return $this->model->where('id', $priceId)->delete();
    }

    public function getPaginatedByCategoryId($request, $nextId)
    {
        $prices = $this->model->where(function ($query) use ($nextId) {
            if ($nextId != 0) {
                $query->where('id', '<=', $nextId);
            }
        })
            ->where('vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
            ->where('service_category_id', $this->electricalServiceCategoryId)
            ->orderBy('id', 'DESC')->limit(10 + 1)->get();

        $totalCount = $prices->count();

        if ($totalCount > 10) {
            $this->nextId = $prices[10]->id;
            unset($prices[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        foreach ($prices as $price) {
            $price->subservicecategory = $this->getSubserviceCategoryByPrice($price->service_type_id);
        }

        return ["result"=>$prices,"nextId"=>$this->nextId];
    }

    public function getSubserviceCategoryByPrice($serviceTypeId)
    {
        $subserviceCatId = $this->serviceTypeModel->find($serviceTypeId)->sub_service_category_id;
        return $this->subServiceCategoryModel->find($subserviceCatId);
    }

    public function isAuthCategoryWithServicePrice($request, $priceId)
    {
        return $this->model->where('id', $priceId)->where('service_category_id', $this->electricalServiceCategoryId)->where('vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)->first();
    }
}
