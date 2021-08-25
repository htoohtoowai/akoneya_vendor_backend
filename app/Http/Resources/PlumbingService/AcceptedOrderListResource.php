<?php

namespace App\Http\Resources\PlumbingService;

use Illuminate\Http\Resources\Json\JsonResource;

class AcceptedOrderListResource extends JsonResource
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
            'customer' =>optional($this->customer->personalInfo)->name,
            'zone' => [
                'id'=>$this->zone_id, 
                'name'=>trans('zones.zoneSelections.'.$this->zone_id.'.name')
            ],
            'township' => [
                    'id'=>$this->township_id, 
                    'name'=>changeLanguage($request, $this->township->township_name, $this->township->township_name_mm, $this->township->township_name_zh)
            ],
            'desireDate' => $this->desire_date,
            'desireTime' => $this->desire_time,
            'totalPrice' => $this->getTotalPrice(),//$this->total_price,
            'orderStatus'=> $this->order_status
        ];
    }
}
