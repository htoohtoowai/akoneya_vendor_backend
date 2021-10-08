<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class FoodMonthlyReportOrderListResource extends JsonResource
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
            'desireDate' => $this->desire_date,
            'desireTime' => $this->desire_time,
            'createdDate' => strTo24hrFormat($this->created_at),
            'orderType' => $this->order_type,
            'totalPrice' => $this->total_price,
        ];
    }
}
