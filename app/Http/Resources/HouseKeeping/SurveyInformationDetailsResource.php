<?php

namespace App\Http\Resources\HouseKeeping;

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
        // dd(optional($this->serviceType)->subServiceCategory);
        return [
            'id' => $this->id,
            'subServiceCategory' => [
                'id' => optional(optional($this->serviceType)->subServiceCategory)->id,
                'name' => optional(optional($this->serviceType)->subServiceCategory)->name,
            ],
            'serviceType'=> [
                'id' => $this->service_type_id ,
                'name' => $this->service_type_id == 0 ? $this->description : optional($this->serviceType)->service_name,
            ],
            'duration' => $this->duration,
            'squareFeet' => $this->square_feet,
            'note' => $this->note,
            'totalPrice' => $this->total_price,
        ];
    }
}
