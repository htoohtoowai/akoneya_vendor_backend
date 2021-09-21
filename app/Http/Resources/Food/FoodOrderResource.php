<?php

namespace App\Http\Resources\Food;

use App\Http\Resources\AddressResource;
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
            'id' => $this->id,
            'orderCode' => $this->order_code,
            'orderStatus' => $this->order_status,
            'orderType' => $this->order_type?$this->order_type : "",
            'deliverType' => $this->deliver_type,
            'desireDate' => $this->desire_date,
            'desireTime' => $this->desire_time,
            'deliveryFee' => config('enums.deliveryFee'),
            'totalPrice' => $this->total_price,
            'customer' => optional($this->customer->personalInfo)->name,
            'phone' => optional($this->customer->personalInfo)->phone,
            'orderedAddress' => new AddressResource($this->customerAddress),
            'details' => FoodOrderDetailResource::collection(optional($this->foodOrderDetails)),
            'review' => new FoodOrderReviewResource($this->orderReview),
            'createdDate' => strTo24hrFormat($this->created_at)
        ];
    }
}
