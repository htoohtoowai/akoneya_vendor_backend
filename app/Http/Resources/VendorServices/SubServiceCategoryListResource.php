<?php

namespace App\Http\Resources\VendorServices;

use Illuminate\Http\Resources\Json\JsonResource;

class SubServiceCategoryListResource extends JsonResource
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
            'name' => $this->name,
            'priceUnit' => $this->price_unit,
        ];
    }
}
