<?php

namespace App\Http\Resources\HouseKeeping;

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
            'orderNumber' => $this->order_code,
            'location' => $this->personalInfo->address,
            'desireTimeFrom' => $this->desire_time,
            'desireTimeTo' => $this->desire_time_to,
            'details' => SurveyInformationDetailsResource::collection($this->hkSurveys)
        ];
    }
}
