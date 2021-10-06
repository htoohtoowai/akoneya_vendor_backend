<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class DailyReportResource extends JsonResource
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
           'orderedData' => $request->showBy == config('enums.foodShop.sortingForReport.amount') ? (int) $this->total_amount : (int) $this->order_count,
           'time' => $this->formatted_date.':00',
       ];
    }
}
