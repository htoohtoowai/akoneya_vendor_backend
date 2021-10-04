<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class FoodMonthlyReportListResource extends JsonResource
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
            // 'orderId' => $this->order_id,
            'orderedDate' => $this->date,
            'qty' => $this->qty,
            'amount' => $this->total_price
        ];
    }
}
