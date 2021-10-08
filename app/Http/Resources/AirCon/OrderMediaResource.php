<?php

namespace App\Http\Resources\AirCon;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderMediaResource extends JsonResource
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
            'image' => getFileUrlFromAkoneyaMedia($this->image),
        ];
    }
}
