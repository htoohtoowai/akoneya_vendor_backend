<?php

namespace App\Repositories\Food;

use App\Models\Foods\FoodMenu;
use App\Models\Foods\FoodShop;
use App\Models\Foods\FoodShopCategory;
use App\Repositories\BaseRepository;
use App\User;

class FoodMonthlyReportRepository extends BaseRepository
{
    public function __construct(FoodMenu $model, User $vendorUsrModel)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->foodMenuDirectory = config('media.foodShop.menu.directory');
        $this->perPage = config('enums.perPage');
    }

    public function getMenu()
    {
        
    }
}
