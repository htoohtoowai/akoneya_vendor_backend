<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class FoodDailyMenuReportListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // dd($this['category']['name']);
    //   dd($this->order_count);
        // $totalOrderCount =0;
        // $totalOrderCount += $this->order_count;
        return [
            'category' => new FoodDailyReportCategoryResource($this['category']),
        ];
    }
}
