<?php

namespace App\Http\Resources\PlumbingService;

use App\Http\Resources\VendorServices\SubServiceCategoryResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ServicePriceListResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'vendorId' => $this->vendor_id,
            'serviceCategory' => new SubServiceCategoryResource(optional($this->serviceType)->subServiceCategory),
            'serviceType' => new ServiceTypeResource($this->serviceType),
            'price' => $this->price,
        ];
    }
}
