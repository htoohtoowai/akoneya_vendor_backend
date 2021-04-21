<?php

namespace App\Http\Resources\VendorServices;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\TownshipResource;

class ServicePriceListResource extends JsonResource
{
   
    public function toArray($request)
    {
        
        return [
            'id' => $this->id,
            'vendorId' => $this->vendor_id,
            'serviceCategory' => $this->serviceCategory->name,
            'serviceType' => $this->serviceType->service_name,
            'price' => $this->price,
        ];

    }
}
