<?php

namespace App\Http\Resources\AirCon;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderAcceptResource extends JsonResource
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
            'customerId' => $this->customer->id,
            'customer' => $this->customer->name,
            'address' => $this->address,
            'zone' => [
                'id'=>$this->zone_id, 
                'name'=>trans('zones.zoneSelections.'.$this->zone_id.'.name')
            ],
            'township' => [
                    'id'=>$this->township_id, 
                    'name'=>changeLanguage($request, $this->township->township_name, $this->township->township_name_mm, $this->township->township_name_zh)
            ],
        ];
    }
}
