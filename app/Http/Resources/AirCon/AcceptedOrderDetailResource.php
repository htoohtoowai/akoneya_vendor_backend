<?php

namespace App\Http\Resources\AirCon;

use Illuminate\Http\Resources\Json\JsonResource;

class AcceptedOrderDetailResource extends JsonResource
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
            'customer' => [
                'id'=>$this->customer->id, 
                'name'=>$this->customer->name,
                'phone'=>$this->customer->phone ?? "",
                'address'=>$this->customer->address ?? "",
            ],
            'zone' => [
                'id'=>$this->zone_id, 
                'name'=>config('zones.zoneSelections.'.$this->zone_id.'.name')
            ],
            'township' => [
                    'id'=>$this->township_id, 
                    'name'=>$this->township->township_name
            ],
            'details' => AcceptedOrderServiceDetailResource::collection($this->airConServiceOrderDetails),
            'desireDate' => $this->desire_date,
            'desireTime' => $this->desire_time,
            'priceDiscount' => $this->point * config('point.airconservice.price_per_point'),
            'totalPrice' => $this->total_price,
            'orderCode' => $this->order_code,
            'orderStatus'=> $this->order_status,
            'orderConfirmationInfo'=> [
                'arrivalTime'=> $this->orderConfirmationInfo->eta ?? null,
                'manPower'=> $this->orderConfirmationInfo->man_power ?? null,
                'vehicle'=> $this->orderConfirmationInfo->vehicle ?? null,
                'estDuration'=> $this->orderConfirmationInfo->desire_time ?? null
            ],

        ];
    }
}
