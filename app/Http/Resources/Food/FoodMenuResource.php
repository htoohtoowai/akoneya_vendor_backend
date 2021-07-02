<?php

namespace App\Http\Resources\Food;

use App\Http\Resources\TownshipListResource;
use App\Http\Resources\Voucher\VoucherMasterResouce;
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
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'image' => getFileUrlFromAkoneyaMedia($this->image),
            'price' => $this->price,
            'mealType' => $this->meal_type,
            'option' => json_decode($this->option),
        ];
    }
}
