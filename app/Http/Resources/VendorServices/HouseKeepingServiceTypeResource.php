<?php

namespace App\Http\Resources\VendorServices;

use Illuminate\Http\Resources\Json\JsonResource;

class HouseKeepingServiceTypeResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->service_name,
        ];
    }
}
