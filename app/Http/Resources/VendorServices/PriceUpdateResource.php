<?php

namespace App\Http\Resources\VendorServices;

use Illuminate\Http\Resources\Json\JsonResource;

class PriceUpdateResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'vendorId' => $this->vendor_id,
            'serviceCategory' => new ServiceCategoryResource($this->serviceCategory),
            'serviceType' => new ServiceTypeResource($this->serviceType),
            'price' => $this->price,
        ];
    }
}
