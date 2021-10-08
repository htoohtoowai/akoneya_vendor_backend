<?php

namespace App\Http\Resources\AirCon;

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
            'airConType' => changeLanguage($request, $this->airConType->name, $this->airConType->mm_name, $this->airConType->zh_name),
            'airConTypeUrl' => $this->airConType->image ? getFileUrlFromAkoneyaMedia($this->airConType->image) : null,
            'airConPower' => changeLanguage($request, $this->airConPower->name, $this->airConPower->mm_name, $this->airConPower->zh_name),
            'airConPowerUrl' => $this->media ? OrderMediaResource::collection($this->media) : null,
            'serviceType'=> changeLanguage($request, $this->serviceType->service_name, $this->serviceType->mm_service_name, $this->serviceType->zh_service_name)
        ];
    }
}
