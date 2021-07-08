<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\AddressResource;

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
            'customer' =>  optional($this->customer->personalInfo)->name,
            'orderedAddress' => new AddressResource($this->customerAddress),
            'details' => FoodOrderDetailResource::collection(optional($this->foodOrderDetails)),
            'reviews' =>  new FoodOrderReviewResource($this->orderReview)
        ];
    }
}
