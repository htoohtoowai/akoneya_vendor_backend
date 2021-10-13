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
            'order' => [
                'id'=> $this->id,
                'code' => $this->order_code
             ],
            'location' => $this->address,
            'desireTimeFrom' => $this->desire_time,
            'desireTimeTo' => $this->desire_time_to,
            'details' => SurveyInformationDetailsResource::collection($this->electricalServiceSurveys)
        ];
    }
}
