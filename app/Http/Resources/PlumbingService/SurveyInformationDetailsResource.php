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
            'serviceTypeId' => $this->service_type_id,
            'serviceName' => $this->service_type_id == 0 ? $this->description : optional($this->serviceType)->service_name,
            'subServiceCategoryId' => $this->sub_service_category_id,
            'subServiceCategoryName' => optional($this->serviceCategory)->name,
            'buildingTypeId' => $this->building_type_id,
            'buildingTypeName' => optional($this->buildingType)->name,
            'description' => $this->description,
            'isFreeText' => (bool) $this->is_free_text,
            'remark' => $this->remark
        ];
    }
}
