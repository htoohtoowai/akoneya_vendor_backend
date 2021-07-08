<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class FoodShopPostResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'createdAt' => strTo24hrFormat($this->created_at),
            'mediaList' => FoodShopPostMediaResource::collection($this->media),
            'likeCount' => $this->likes->count(),
            'commentCount' => $this->comments->count(),
        ];
    }
}
