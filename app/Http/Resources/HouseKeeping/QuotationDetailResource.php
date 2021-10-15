<?php

namespace App\Http\Resources\HouseKeeping;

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
            'status'=>$this->status,
            'totalAmount'=>$this->total,
            "discount" =>$this->discount,
            'netAmount'=>$this->net_amount,
            'createdAt' => strTo24hrFormat($this->created_at),
            'location'=>$this->order->customer->personalInfo->address,
            'desireTime'=>$this->order->desire_time,
            'isFreelancer' => (bool)$this->order->is_individual,
            'order'=>[
                'id'=>$this->order->id,
                'code'=>$this->order->order_code
            ],
            'details' => QuotationDetailListResource::collection(optional($this->quotationDetailHousekeeping)),
 
        ];
    }
}
