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
            'serviceTypeName' => optional($this->serviceType)->service_name,
            'duration' => (bool) $this->quotation->order->is_individual?$this->duration : null,
            'squareFeet' => (bool)$this->quotation->order->is_individual? null : $this->square_feet,
            'note' => $this->note,
            'totalPrice' => $this->total_price,
        ];
    }
}
