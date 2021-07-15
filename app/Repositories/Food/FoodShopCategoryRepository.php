<?php

namespace App\Repositories\Food;

use App\Models\Foods\FoodShopCategory;
use App\Repositories\BaseRepository;

class FoodShopCategoryRepository extends BaseRepository
{
    public function __construct(FoodShopCategory $model)
    {
        $this->model = $model;
    }

    public function getAllFoodShopCategory($vendorId)
    {
        return $this->model->where('vendor_id', $vendorId)->orderBy('id', 'ASC')->get();
    }

    public function checkNameDuplication($categoryId, $vendorId, $name)
    {
        if ($categoryId) {
            return $this->model->where('id', '<>', $categoryId)->where('vendor_id', $vendorId)->where('name', $name)->first();
        }

        return $this->model->where('vendor_id', $vendorId)->where('name', $name)->first();
    }

    public function getByFoodCategoryIdAndvendorId($categoryId, $vendorId)
    {
        return $this->model->where('id', $categoryId)->where('vendor_id', $vendorId)->first();
    }

    public function getCategoryByAuthId($authId)
    {
        return $this->model->where('vendor_id', $authId)->first();
    }
}
