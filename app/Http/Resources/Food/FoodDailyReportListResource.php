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
        return parent::toArray($request);
    }
}
