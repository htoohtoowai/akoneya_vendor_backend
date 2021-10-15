<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class FoodDailyReportAllMenuResource extends JsonResource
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
            'image' => getFileUrlFromAkoneyaMedia($this->image),
            'name' => $this->name,
            'orderedQtyCount' => $this->order_count,
        ];
    }
}
