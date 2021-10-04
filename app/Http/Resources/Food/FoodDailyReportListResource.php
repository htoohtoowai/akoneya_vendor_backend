<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class FoodDailyReportListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        dd($this->created_at);
        return [
            'orderedTime' => $this->created_at->format('H:i'),
            'totalQty' => $this->totalQty,
            'amount' => $this->total_price
        ];
    }
}
