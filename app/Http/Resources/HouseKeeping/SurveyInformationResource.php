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
        // dd($this->id);
        return [
            'order' =>[
                'id' => $this->id,
                'code' => $this->order_code,
                'desireTimeFrom'=> date("j M Y", strtotime($this->desire_date)),
                'desireTimeTo' => $this->desire_time_to,

            ],
            'location' => $this->personalInfo->address,
            'isFreelancer' => (bool)$this->is_individual,
            'details' => SurveyInformationDetailsResource::collection($this->hkSurveys)
        ];
    }
}
