<?php

namespace App\Http\Resources\ElectricalService;

use Illuminate\Http\Resources\Json\JsonResource;

class QuotationListByOrderResource extends JsonResource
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
            'code' => $this->quotation_code,
            'status' => $this->status,
            'totalAmount' => $this->total,
            'discount' => $this->discount,
            'netAmount' => $this->net_amount,
            'totalService' => $this->quotationDetailElectrical->count(),
            'createdAt' => strTo24hrFormat($this->created_at),
            'order' => [
                'id' => $this->order->id,
                'code' => $this->order->order_code,
            ],
        ];
    }
}
