<?php

namespace App\Http\Resources\VendorServices;

use Illuminate\Http\Resources\Json\JsonResource;

class ServiceCategoryAvaliableResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->serviceCategory['id'],
            'name' => $this->serviceCategory['name'],
        ];
    }
}
