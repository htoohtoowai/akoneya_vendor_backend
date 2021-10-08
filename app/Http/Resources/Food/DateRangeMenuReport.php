<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class DateRangeMenuReport extends JsonResource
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
            'orderedDate' => $this->created_at->format('Y-m-d'),
            'totalQty' => $this->totalQty,
            'totalAmount' => $this->totalAmount,
        ];
    }
}
