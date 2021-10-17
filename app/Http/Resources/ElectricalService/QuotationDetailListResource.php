<?php

namespace App\Http\Resources\ElectricalService;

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
            'itemType'=> [
                'id' =>$this->service_type_id,
                'name' => changeLanguage($request, optional($this->serviceType)->service_name, optional($this->serviceType)->mm_service_name, optional($this->serviceType)->zh_service_name)
            ],
            'price' => $this->price,
            'qty' => $this->quantity,
            'discountPercent' => $this->discount_percent,
            'discountAmount' => $this->discount_amount,
            'lineTotal' => $this->total_price,
            'description' => $this->description,
            'isFreeText' => (bool) $this->is_free_text,
        ];
    }
}
