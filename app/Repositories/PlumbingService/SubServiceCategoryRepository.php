<?php
namespace App\Repositories\PlumbingService;

use App\Repositories\BaseRepository;
use App\Models\Service\SubServiceCategory;

class SubServiceCategoryRepository extends BaseRepository
{
    public function __construct(SubServiceCategory $model)
    {
        $this->model = $model;
    }

    public function isExistSubCategoryMatchCategory($categoryId, $id)
    {
        return $this->model->where('service_category_id', $categoryId)->find($id);
    }
}
