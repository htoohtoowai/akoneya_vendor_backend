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
            'serviceDescription' => $this->service_description,
            'serviceDetailsDescription' => $this->service_details_description,
            'image'=> $this->image ? getFileUrlFromAkoneyaMedia($this->image) : null,
        ];
    }
}
