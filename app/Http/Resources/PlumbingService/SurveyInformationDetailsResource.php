<?php

namespace App\Http\Resources\PlumbingService;

use Illuminate\Http\Resources\Json\JsonResource;

class SurveyInformationDetailsResource extends JsonResource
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
            'serviceType' =>[
                'id'=> $this->service_type_id,
                'name' => $this->service_type_id == 0 ? $this->description : optional($this->serviceType)->service_name,
            ],
            'subServiceCategory' => [
                'id'=>$this->sub_service_category_id,
                'name' => optional($this->serviceCategory)->name
            ],
            'buildingType' => [
                'id'=>$this->building_type_id,
                'name' => optional($this->buildingType)->name,
            ] ,
            'description' => $this->description,
            'isFreeText' => (bool) $this->is_free_text,
            'remark' => $this->remark
        ];
    }
}
