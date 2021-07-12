<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class FoodOrderReviewResource extends JsonResource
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
            'customerName' => optional($this->customer->personalInfo)->name,
            'profile' => getFileUrlFromAkoneyaMedia(optional($this->customer->personalInfo)->image),
            'rate' => $this->rating,
            'comment' => $this->comment,
            'commentedAt' => strTo24hrFormat($this->created_at),
        ];
    }
}
