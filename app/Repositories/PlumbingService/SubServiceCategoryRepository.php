<?php

namespace App\Repositories\PlumbingService;

use App\Models\Service\SubServiceCategory;
use App\Repositories\BaseRepository;

class SubServiceCategoryRepository extends BaseRepository
{
    public function __construct(SubServiceCategory $model)
    {
        $this->model = $model;
    }

    public function getSubServiceByIdAndCategoryId($categoryId, $id)
    {
        return $this->model->where('service_category_id', $categoryId)->find($id);
    }
}
