<?php

namespace App\Http\Resources\Voucher;

use Illuminate\Http\Resources\Json\JsonResource;

class VoucherDetailListResource extends JsonResource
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
            'serviceTypeId' => $this->service_type_id,
            'serviceName' => optional($this->serviceType)->service_name,
            'price' => $this->price,
            'qty' => $this->qty,
            'discountPercent' => $this->discount_percent,
            'discountAmount' => $this->discount_amount,
            'lineTotal' => $this->line_total,
            'description' => $this->description,
            'isFreeText' => (bool) $this->free_text,
            'isFoc' => (bool) $this->foc,
        ];
    }
}
