<?php

namespace App\Http\Resources\ElectricalService;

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
            'note' => $this->note,
            'quantity' => $this->quantity,
            'price' => $this->price,
            'serviceType' => [
                'id' =>$this->sub_service_category_id,
                'name' => changeLanguage($request, $this->subServiceCategory->name, $this->subServiceCategory->mm_name, $this->subServiceCategory->zh_name),
            ],
            'itemType'=> [
                'id' =>$this->service_type_id,
                'name' => changeLanguage($request, $this->serviceType->service_name, $this->serviceType->mm_service_name, $this->serviceType->zh_service_name)
            ],
            'categoryType' => [
                'id' =>$this->electrical_service_category_id,
                'name'=>changeLanguage($request, $this->electricalServiceCategory->name ?? null, $this->electricalServiceCategory->mm_name ?? null, $this->electricalServiceCategory->zh_name ?? null)
            ],
            'buildingType' =>[
                'id' =>$this->building_type_id,
                'name'=>changeLanguage($request, $this->buildingType->name, $this->buildingType->mm_name, $this->buildingType->zh_name),
            ]
        ];
    }
}
