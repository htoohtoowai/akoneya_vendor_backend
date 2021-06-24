<?php

namespace App\Http\Resources\Voucher;

use Illuminate\Http\Resources\Json\JsonResource;

class VoucherDetailResource extends JsonResource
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
            'order_id' => $this->order_id,
            'code' => $this->voucher_code,
            'vendorName' => optional($this->vendor)->name,
            'customerName' => optional($this->customer->personalInfo)->name,
            'totalPrice' => $this->total_price,
            'discountPercent' => $this->discount_percent,
            'discountAmount' => $this->discount_amount,
            'netAmount' => $this->net_amount,
            'status' => $this->status,
            'date' => $this->date,
            'remark' => $this->remark,
            'sign' => ($this->sign != null ? getFileUrlFromAkoneyaMedia($this->sign) : null),
            'voucherDetails' => VoucherDetailListResource::collection(optional($this->voucherDetail)),
        ];
    }
}
