<?php

namespace App\Http\Resources\PlumbingService;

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
        if ($this->discount_amount != 0) {
            $discountedTotal = $this->price - $this->discount_amount;
            $this->discount_percent = 0;
        } else {
            $discountedTotal = ($this->price - ($this->price *  ($this->discount_percent / 100)));
            $this->discount_amount = 0;
        }
        return [
            'id' => $this->id,
            'serviceType' =>[
                'id' => $this->service_type_id,
                'name' => $this->service_type_id == 0 ? $this->description : optional($this->serviceType)->service_name
            ],
            'subServiceCategory' =>[
                'id' => $this->sub_service_category_id,
                'name'=>optional($this->serviceCategory)->name,
            ],
            'price' => $this->price,
            'lineTotal' => $this->line_total,
            'discountPercent' => $this->discount_percent,
            'discountAmount' => $this->discount_amount,
            'discountLineTotal' => $discountedTotal,
            'description' => $this->description,
            'isFreeText' => (bool) $this->is_free_text,
        ];
    }
}
