<?php

namespace App\Repositories\Food;

use App\Models\Foods\FoodShopPost;
use App\Repositories\BaseRepository;

class FoodShopPostRepository extends BaseRepository
{
    public function __construct(FoodShopPost $model)
    {
        $this->model = $model;
    }
}
