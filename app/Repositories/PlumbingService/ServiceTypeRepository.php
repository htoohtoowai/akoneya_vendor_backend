<?php

namespace App\Repositories\PlumbingService;

use App\Models\Service\ServiceType;
use App\Repositories\BaseRepository;

class ServiceTypeRepository extends BaseRepository
{
    public function __construct(ServiceType $model)
    {
        $this->model = $model;
    }

    public function getServiceTypeByCategoryAndSubService($categoryId, $subCategoryId, $id)
    {
        return $this->model->where('service_category_id', $categoryId)->where('sub_service_category_id', $subCategoryId)->find($id);
    }
}
