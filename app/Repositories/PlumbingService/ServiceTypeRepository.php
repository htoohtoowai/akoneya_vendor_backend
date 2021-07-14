<?php
namespace App\Repositories\PlumbingService;

use App\Repositories\BaseRepository;
use App\Models\Service\ServiceType;

class ServiceTypeRepository extends BaseRepository
{
    public function __construct(ServiceType $model)
    {
        $this->model = $model;
    }
    public function isExitServieTypeMathCategoryAndSubCategory($categoryId, $subCategoryId, $id)
    {
        return $this->model->where('service_category_id', $categoryId)->where('sub_service_category_id', $subCategoryId)->find($id);
    }
}
