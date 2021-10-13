<?php

namespace App\Http\Resources\PlumbingService;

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
            'id' =>[
                'id' =>  $this->id,
                'code' =>  $this->order_code,
            ],
            'location' => $this->personalInfo->address,
            'desireTimeFrom' => $this->desire_time,
            'desireTimeTo' => $this->desire_time_to,
            'details' => SurveyInformationDetailsResource::collection($this->plumbingSurveys)
        ];
    }
}
