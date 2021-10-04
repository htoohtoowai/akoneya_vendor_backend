<?php

namespace App\Http\Resources\Food;

use App\Http\Resources\AddressResource;
use Illuminate\Http\Resources\Json\JsonResource;

class FoodOrderListResource extends JsonResource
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
            'orderCode' => $this->order_code,
            'customer' => optional(optional($this->customer)->personalInfo)->name,
            'orderedAddress' => new AddressResource($this->customerAddress),
            'deliverType' => $this->deliver_type,
            'desireDate' => $this->desire_date,
            'desireTime' => $this->desire_time,
            'totalPrice' => $this->total_price,
            'orderStatus' => $this->order_status,
            'orderType' => $this->order_type?$this->order_type : "",
            'createdDate' => strTo24hrFormat($this->created_at)
        ];
    }
}
