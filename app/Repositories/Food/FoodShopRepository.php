<?php

namespace App\Repositories\Food;

use App\Models\Foods\FoodShop;
use App\Repositories\BaseRepository;

class FoodShopRepository extends BaseRepository
{
    public function __construct(FoodShop $model)
    {
        $this->model = $model;
    }

    public function checkFoodShopByVendorId($id, $vendorId)
    {
        return $this->model->where('id', $id)->where('vendor_id', $vendorId)->first();
    }
}
