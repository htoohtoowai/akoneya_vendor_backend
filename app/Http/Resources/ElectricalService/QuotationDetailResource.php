<?php

namespace App\Http\Resources\ElectricalService;

use Illuminate\Http\Resources\Json\JsonResource;

class QuotationDetailResource extends JsonResource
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
            'code' => $this->quotation_code,
            'discount'=>$this->discount,
            'total'=>$this->total,
            'netAmount'=>$this->net_amount,
            'status'=>$this->status,
            'isRead'=>(bool)$this->is_read,
            'createdAt' => strTo24hrFormat($this->created_at),
            'updatedAt' => strTo24hrFormat($this->updated_at),
            'details' => QuotationDetailListResource::collection(optional($this->quotationDetailElectrical)),

        ];
    }
}
