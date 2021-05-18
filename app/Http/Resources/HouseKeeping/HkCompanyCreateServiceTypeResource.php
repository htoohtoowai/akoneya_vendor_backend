<?php

namespace App\Http\Resources\HouseKeeping;

use Illuminate\Http\Resources\Json\JsonResource;

class HkCompanyCreateServiceTypeResource extends JsonResource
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
            'serviceCategoryId' => $this->service_category_id,
            'name' => $this->service_name,
            'serviceDescription' => $this->service_description,
            'subServiceCategoryId' => $this->sub_service_category_id,
            'serviceDetailsDescription' => $this->service_details_description,
            'image' =>  getFileUrlFromAkoneyaMedia($this->image),
        ];
       
    }
}
