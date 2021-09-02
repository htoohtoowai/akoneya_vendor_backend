<?php

namespace App\Repositories\VendorServices;

use App\Models\Service\ServicePrice;
use App\Models\Service\ServiceType;
use App\Repositories\BaseRepository;

class ServiceTypeRepository extends BaseRepository
{
    public function __construct(ServiceType $model, ServicePrice $servicePriceModel)
    {
        $this->model = $model;
        $this->publicStatus = config('enums.enablePublishStatus');
        $this->servicePriceModel = $servicePriceModel;
    }

    public function getServiceTypeWithPriceBySubserviceCategoryId($subServiceCategoryId, $vendorInfoId)
    {
        $serviceTypes = $this->model->where('sub_service_category_id', $subServiceCategoryId)->where('publish_status', config('enums.enablePublishStatus'))->get();
        foreach ($serviceTypes as $key => $serviceType) {
            $serviceType['price'] = $this->servicePriceModel->where('service_category_id', config('enums.serviceCategory.electrical'))->where('service_type_id', $serviceType->id)->where('vendor_id', $vendorInfoId)->pluck('price')->avg();
        }

        return $serviceTypes;
    }
}
