<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\AddressResource;

class FoodOrderListResource extends JsonResource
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
            'id' => $this->id,
            'customer' =>  optional($this->customer->personalInfo)->name,
            'orderedAddress'=>new AddressResource($this->customerAddress),
            'desireDate' => $this->desire_date,
            'desireTime' => $this->desire_time,
            'totalPrice' => $this->total_price,
            'orderStatus' => $this->order_status
        ];
    }
}
