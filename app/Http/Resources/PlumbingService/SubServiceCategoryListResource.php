<?php

namespace App\Http\Resources\PlumbingService;

use App\Http\Resources\ElectricalService\ServiceTypeResource;
use Illuminate\Http\Resources\Json\JsonResource;

class SubServiceCategoryListResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => changeLanguage($request, $this->name, $this->mm_name, $this->zh_name),
            'serviceType' => ServiceTypeResource::collection($this->serviceType),
        ];
    }
}
