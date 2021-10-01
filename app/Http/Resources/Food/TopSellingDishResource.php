<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class TopSellingDishResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'menu' => [
                'id' => $this->food_menu_id,
                'image' => $this->foodMenu->image ? getFileUrlFromAkoneyaMedia($this->foodMenu->image) : null,
                'name' => $this->foodMenu->name,
                'price' => $this->foodMenu->price
            ],
            'orderedQtyCount' => $this->order_count,
            'totalPrice' => $this->total_prices
        ];
    }
}
