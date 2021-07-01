<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class FoodShopPostMediaResource extends JsonResource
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
        if (isset($this->media_path)) {
            $media = getFileUrlFromAkoneyaMedia($this->media_path);
        }

        return [
            'id' => $this->id,
            'url' => $media ?? '',
        ];
    }
}
