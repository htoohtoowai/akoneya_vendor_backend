<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class DateRangeMenuResource extends JsonResource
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
            'image' => $this->image ? getFileUrlFromAkoneyaMedia($this->image) : null,
            'name' => $this->name,
            'orderedQtyCount' => $this->order_count,
        ];
    }
}
