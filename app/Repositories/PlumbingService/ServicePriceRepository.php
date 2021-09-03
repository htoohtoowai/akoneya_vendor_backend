<?php

namespace App\Repositories\PlumbingService;

use App\Models\Service\ServicePrice;
use App\Repositories\BaseRepository;

class ServicePriceRepository extends BaseRepository
{
    public function __construct(ServicePrice $model)
    {
        $this->model = $model;
        $this->perPage = config('enums.perPage');
    }

    public function isExistPriceWithServiceTypeAndAuthVendor($serviceTypeId, $authId)
    {
        return $this->model->where('service_type_id', $serviceTypeId)->where('vendor_id', $this->getUserInfo($authId)->vendor_id)->first();
    }

    public function createPlumbingServicePrice($serviceCategoryId, $request)
    {
        $this->model->create([
            'service_category_id' => $serviceCategoryId,
            'service_type_id' => $request->serviceTypeId,
            'vendor_id' => $this->getUserInfo($request->auth_user_id)->vendor_id,
            'price' => $request->price,
        ]);
    }
}
