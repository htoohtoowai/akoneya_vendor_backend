<?php

namespace App\Http\Resources\ElectricalService;

use Illuminate\Http\Resources\Json\JsonResource;

class SurveyInformationListResource extends JsonResource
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
            'id'=> $this->id,
            'orderCode' => $this->order_code,
            'date' => date("j M Y", strtotime($this->desire_date)),
            'numberOfSurveys' => count($this->electricalServiceSurveys)
        ];
    }
}
