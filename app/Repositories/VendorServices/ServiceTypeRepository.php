<?php
namespace App\Repositories\VendorServices;

use App\Repositories\BaseRepository;
use App\Models\Service\ServiceType;

class ServiceTypeRepository extends BaseRepository
{
    public function __construct(ServiceType $model)
    {
        $this->model = $model;
    }
}
