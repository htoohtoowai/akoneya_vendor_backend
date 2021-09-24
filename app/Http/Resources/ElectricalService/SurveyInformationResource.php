<?php

namespace App\Http\Resources\ElectricalService;

use Illuminate\Http\Resources\Json\JsonResource;

class SurveyInformationResource extends JsonResource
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
            'serviceName' => optional($this->serviceType)->service_name,
            'qty' => $this->quantity,
            'airconTypeId' => $this->airconType->id,
            'airconTypeName' => changeLanguage($request, optional($this->airconType)->name, optional($this->airconType)->mm_name, optional($this->airconType)->zh_name),
            'airconPowerId' => $this->airconPower->id,
            'airconPowerName' => changeLanguage($request, optional($this->airconPower)->name, optional($this->airconPower)->mm_name, optional($this->airconPower)->zh_name),
            'description' => $this->description,
            'isFreeText' => (bool) $this->is_free_text,
            'remark' => $this->remark
        ];
    }
}
