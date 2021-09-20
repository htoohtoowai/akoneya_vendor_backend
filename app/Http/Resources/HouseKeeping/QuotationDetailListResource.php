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
            'duration' => $this->duration,
            'note' => $this->note,
            'totalPrice' => $this->total_price,
        ];
    }
}
