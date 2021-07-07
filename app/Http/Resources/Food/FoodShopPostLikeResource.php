<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class FoodShopPostLikeResource extends JsonResource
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
            'id' => $this->id,
            'customer' =>[
                'name'=>optional($this->customer)->name,
                'profile'=>optional($this->customer)->image?getFileUrlFromAkoneyaMedia(optional($this->customer)->image) : null,
            ]
        ];
    }
}
