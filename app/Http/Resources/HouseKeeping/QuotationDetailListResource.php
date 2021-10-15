<?php

namespace App\Http\Resources\HouseKeeping;

use Illuminate\Http\Resources\Json\JsonResource;

class QuotationDetailListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'subServiceCategory' => [
                'id' => optional(optional($this->serviceType)->subServiceCategory)->id,
                'name' => optional(optional($this->serviceType)->subServiceCategory)->name,
            ],
            'serviceType' => [
                'id' => $this->service_type_id,
                'name' => $this->service_type_id == 0 ? $this->description : optional($this->serviceType)->service_name,
            ],
            'duration' => (bool) $this->quotation->order->is_individual?$this->duration : null,
            'squareFeet' => (bool)$this->quotation->order->is_individual? null : $this->square_feet,
            'description' => $this->description,
            'totalPrice' => $this->total_price,
        ];
    }
}
