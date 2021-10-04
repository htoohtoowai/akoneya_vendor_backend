<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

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
            'orderedDate' => Carbon::parse($this->created_at)->format('Y-m'),
            'totalQty' => $this->totalQty,
            'totalAmount' => $this->totalAmount
        ];
    }
}
