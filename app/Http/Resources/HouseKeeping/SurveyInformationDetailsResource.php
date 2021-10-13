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
        return [
            'id' => $this->id,
            'serviceType' => [
                'id' => $this->service_type_id,
                'name' => $this->service_type_id == 0 ? $this->note : optional($this->serviceType)->service_name,
            ],
            'duration' => (bool) $this->order->is_individual?$this->duration : null,
            'squareFeet' => (bool)$this->order->is_individual? null : $this->square_feet,
            'note' => $this->note,
            'totalPrice' => $this->total_price,
        ];
    }
}
