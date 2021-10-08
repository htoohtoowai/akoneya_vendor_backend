<?php

namespace App\Http\Resources\ElectricalService;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\VendorServices\ServiceTypeResource;
use App\Http\Resources\VendorServices\SubServiceCategoryResource;

class PriceCreateResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'vendorId' => $this->vendor_id,
            'serviceCategory' => new SubServiceCategoryResource($this->subservicecategory),
            'serviceType' => new ServiceTypeResource($this->serviceType),
            'price' => (double)$this->price,
        ];
    }
}
