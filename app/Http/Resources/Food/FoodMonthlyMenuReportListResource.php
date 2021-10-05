<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class FoodMonthlyMenuReportListResource extends JsonResource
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
            'category' => $this['category'],
            'menus' => FoodMonthlyMenuResource::collection($this['menu'])
        ];
    }
}
