<?php

namespace App\Http\Resources\AirCon;

use Illuminate\Http\Resources\Json\JsonResource;

class AcceptedOrderServiceDetailResource extends JsonResource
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
            'airConType' => new AirConTypeResource($this->airConType),
            'airConPower' => new AirConPowerResource($this->airConPower),
        ];
    }
}
