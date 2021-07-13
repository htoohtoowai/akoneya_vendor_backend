<?php

namespace App\Repositories\VendorServices;

use App\Models\Service\ServiceType;
use App\Repositories\BaseRepository;

class ServiceTypeRepository extends BaseRepository
{
    public function __construct(ServiceType $model)
    {
        $this->model = $model;
        $this->publicStatus = config('enums.enablePublishStatus');
    }

    public function createPlumbingServiceType($request)
    {
        return $this->model->create([
            'service_category_id' => config('enums.serviceCategory.plumbing'),
            'service_name' => $request->serviceName,
            'mm_service_name' => $request->mmServiceName,
            'service_description' => $request->description,
            'sub_service_category_id' => $request->subServiceCategoryId,
            'service_details_description' => $request->detailDescription,
            'publish_status' => $this->publicStatus,
        ]);
    }

    public function getServiceTypeByIds($serviceTypeIds)
    {
        return $this->model->whereIn('id', $serviceTypeIds)->where('service_category_id', config('enums.serviceCategory.plumbing'))->orderBy('id', 'DESC')->get();
    }
}
