<?php

namespace App\Http\Resources\VendorServices;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\TownshipResource;

class RealEstateUploadResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'serviceCategory' => new ServiceCategoryResource($this->serviceCategory),
            'serviceType' => new ServiceTypeResource($this->serviceType),
            'price' => $this->price,
        ];
    }
}
