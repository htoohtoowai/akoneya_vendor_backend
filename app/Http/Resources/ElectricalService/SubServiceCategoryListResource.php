<?php

namespace App\Http\Resources\ElectricalService;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\VendorServices\ServiceTypeResource;

class SubServiceCategoryListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => changeLanguage($request, $this->name, $this->mm_name, $this->zh_name),
            'serviceType'=>ServiceTypeResource::collection($this->serviceType)

        ];
    }
}
