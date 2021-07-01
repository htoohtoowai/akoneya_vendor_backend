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

    public function create($request)
    {
        $this->model->create([
            'vendor_id' => $request->auth_user_id,
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
        ]);
    }
}
