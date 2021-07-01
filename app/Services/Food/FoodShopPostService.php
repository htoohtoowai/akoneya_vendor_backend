<?php

namespace App\Services\Food;

use App\Repositories\Food\FoodShopPostRepository;

class FoodShopPostService
{
    public function __construct(FoodShopPostRepository $foodShopPostRepo)
    {
        $this->foodShopPostRepo = $foodShopPostRepo;
    }

    public function create($request)
    {
        return $this->foodShopPostRepo->create($request);
    }
}
