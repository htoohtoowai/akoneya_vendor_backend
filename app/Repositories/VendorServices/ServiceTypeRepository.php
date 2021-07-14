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
}
