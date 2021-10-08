<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class FoodOrderDetailResource extends JsonResource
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
            'foodMenu' => [
                'id' => optional($this->foodMenu)->id,
                'name' => optional($this->foodMenu)->name,
                'description' => optional($this->foodMenu)->description,
            ],
            'option' => [
                'id' => optional($this->menuOption)->id,
                'name' => optional($this->menuOption)->name,
                'price' => optional($this->menuOption)->price,
            ],
            'addons' => is_null($this->addons) ? $this->addons : $this->getAddOnsByIds(json_decode($this->addons,true)),
            'quantity' => $this->qty,
            'price' => $this->price,
            'totalPrice' => $this->total_price,
            'remark' => $this->remark ? $this->remark : ""
        ];
    }
}
