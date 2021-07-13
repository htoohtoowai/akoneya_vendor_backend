<?php

namespace App\Http\Resources\VendorServices;

use Illuminate\Http\Resources\Json\JsonResource;

class PlumbingServiceTypeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => changeLanguage($request, $this->service_name, $this->mm_service_name, $this->zh_service_name),
            'serviceDescription' => $this->service_description,
            'subServiceCategory' => ($this->sub_service_category_id != 0) ? ['id' => $this->sub_service_category_id, 'name' => changeLanguage($request, $this->subServiceCategory->name, $this->subServiceCategory->mm_name, $this->subServiceCategory->zh_name)] : null,
            'serviceDetailsDescription' => $this->service_details_description,
            'price' => $this->getPriceByServiceTypeId($this->id),
        ];
    }
}
