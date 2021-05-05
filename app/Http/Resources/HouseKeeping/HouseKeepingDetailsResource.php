<?php

namespace App\Http\Resources\HouseKeeping;

use Illuminate\Http\Resources\Json\JsonResource;

class AirConServiceOrderDetailsResource extends JsonResource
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
            'note' => $this->note,
            'quantity' => $this->quantity,
            'price' => $this->price,
            'airConType' => $this->airConType->name,
            'airConPower' => $this->airConPower->name,
            'serviceType'=> $this->serviceType->service_name
        ];
    }
}
