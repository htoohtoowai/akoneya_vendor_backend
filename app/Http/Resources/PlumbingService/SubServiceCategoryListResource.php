<?php

namespace App\Http\Resources\PlumbingService;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\VendorServices\ServiceTypeResource;

class SubServiceCategoryListResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => changeLanguage($request, $this->name, $this->mm_name, $this->zh_name),
            'priceUnit' => $this->price_unit,
            'serviceType'=>ServiceTypeResource::collection($this->serviceType)
        ];
    }
}
