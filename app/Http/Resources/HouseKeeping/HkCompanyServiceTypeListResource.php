<?php

namespace App\Http\Resources\HouseKeeping;

use Illuminate\Http\Resources\Json\JsonResource;

class HkCompanyServiceTypeListResource extends JsonResource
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
            'name' => $this->service_name,
            'serviceDescription' => $this->service_description,
            // 'subServiceCategory'=>(['id'=> $this->sub_service_category_id ,'name'=> $this->subServiceCategory->name ]) ?? null,
            'subServiceCategory'=>$this->sub_service_category_id ?? null,

            'serviceDetailsDescription' => $this->service_details_description,
            'image' =>  getFileUrlFromAkoneyaMedia($this->image),
        ];
    }
}
