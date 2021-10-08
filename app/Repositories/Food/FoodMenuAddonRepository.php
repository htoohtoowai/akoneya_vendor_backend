<?php

namespace App\Repositories\Food;

use App\Models\Foods\FoodMenuAddon;
use App\Repositories\BaseRepository;

class FoodMenuAddonRepository extends BaseRepository
{
    public function __construct(FoodMenuAddon $model)
    {
        $this->model = $model;
    }

    public function createFoodMenuAddon($addons, $foodMenuId)
    {
        if ($addons) {
            foreach ($addons as $addon) {
                $this->model->create([
                'food_menu_id' => $foodMenuId,
                'name' => $addon['name'],
                'price' => isset($addon['price']) ? $addon['price']: null,
            ]);
            }
        }
    }

    public function getByIdsAndFoodMenuId($ids, $foodMenuId)
    {
        return $this->model->whereIn('id', $ids)->where('food_menu_id', $foodMenuId)->get()->toArray();
    }

    public function deleteAddon($deleteAddonIds, $foodMenuId)
    {
        foreach ($deleteAddonIds as $deleteAddonId) {
            $this->model->where('id', $deleteAddonId)->where('food_menu_id', $foodMenuId)->delete();
        }
    }

    public function deleteAddonByFoodMenuId($foodMenuId)
    {
        return $this->model->where('food_menu_id', $foodMenuId)->delete();
    }
}
