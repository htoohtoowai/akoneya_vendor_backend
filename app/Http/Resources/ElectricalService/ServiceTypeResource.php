<?php

namespace App\Http\Resources\ElectricalService;

use Illuminate\Http\Resources\Json\JsonResource;

class ServiceTypeResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => changeLanguage($request, $this->service_name, $this->mm_service_name, $this->zh_service_name),
            'pirce'=>optional($this->servicePrice)->price
        ];
    }
}
