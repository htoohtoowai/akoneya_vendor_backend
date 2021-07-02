<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class FoodOrderResource extends JsonResource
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
            'orderCode' => $this->order_code,
            'orderStatus' => $this->order_status,
            'deliveryFee' => config('enums.deliveryFee'),
            'totalPrice' => $this->total_price,
            'customer' => [
                'name' => $this->customer->name,
                'phone' => optional($this->customerAddress)->phone,
                'address' => optional($this->customerAddress)->address,
            ],

            'details' => FoodOrderDetailResource::collection(optional($this->foodOrderDetails)),
        ];
    }
}
