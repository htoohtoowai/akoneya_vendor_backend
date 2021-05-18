<?php

namespace App\Http\Resources\VendorServices;

use Illuminate\Http\Resources\Json\JsonResource;

class PriceCreateResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'vendorId' => $this->vendor_id,
            'serviceCategory' => new ServiceCategoryResource($this->serviceCategory),
            'serviceType' => new ServiceTypeResource($this->serviceType),
            'price' => (double)$this->price,
        ];
    }
}
