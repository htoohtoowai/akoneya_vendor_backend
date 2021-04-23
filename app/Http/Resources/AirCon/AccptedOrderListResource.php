<?php

namespace App\Http\Resources\AirCon;

use Illuminate\Http\Resources\Json\JsonResource;

class AccptedOrderListResource extends JsonResource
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
            'customer' => $this->customer->name,
            'zone' => [
                'id'=>$this->zone_id, 
                'name'=>config('zones.zoneSelections.'.$this->zone_id.'.name')
            ],
            'township' => [
                    'id'=>$this->township_id, 
                    'name'=>$this->township->township_name
            ],
            'desireDate' => $this->desire_date,
            'desireTime' => $this->desire_time,
            'totalPrice' => $this->total_price,
            'orderStatus'=> config('order.'.$this->order_status.'.name')
        ];
    }
}
