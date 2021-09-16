<?php

namespace App\Repositories\Food;

use App\Models\Foods\FoodMenuOption;
use App\Repositories\BaseRepository;

class FoodMenuOptionRepository extends BaseRepository
{
    public function __construct(FoodMenuOption $model)
    {
        $this->model = $model;
    }

    public function createFoodMenuOption($options, $foodMenuId)
    {
        if ($options) {
           
            foreach ($options as $option) {
                $this->model->create([
                'food_menu_id' => $foodMenuId,
                'name' => $option['name'],
                'price' => isset($option['price']) ?  $option['price']: null,
            ]);
            }
        }
    }

    public function getByIdsAndFoodMenuId($ids, $foodMenuId)
    {
        return $this->model->whereIn('id', $ids)->where('food_menu_id', $foodMenuId)->get()->toArray();
    }

    public function getByFoodMenuId($foodMenuId)
    {
        return $this->model->where('food_menu_id', $foodMenuId)->get();
    }

    public function deleteOption($deleteOptionIds, $foodMenuId)
    {
        foreach ($deleteOptionIds as $deleteOptionId) {
            $this->model->where('id', $deleteOptionId)->where('food_menu_id', $foodMenuId)->delete();
        }
    }

    public function deleteOptionByFoodMenuId($foodMenuId)
    {
        return $this->model->where('food_menu_id', $foodMenuId)->delete();
    }
}
