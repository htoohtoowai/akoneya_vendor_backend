<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class FoodMenuResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request)
    {
        // dd(gettype($this->meal_type));

        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'image' => getFileUrlFromAkoneyaMedia($this->image),
            'price' => $this->price,
            'foodCategory' => new FoodShopCategoryListResource($this->foodCategory),
            'mealType' => json_decode($this->meal_type),
            'option' => FoodMenuOptionResource::collection($this->menuOption),
            'addOn' => FoodMenuAddonResource::collection($this->menuAddon),
            'disable' => $this->disable_status,
            'stockOutToday' => $this->stock_out_status
        ];
    }
}
