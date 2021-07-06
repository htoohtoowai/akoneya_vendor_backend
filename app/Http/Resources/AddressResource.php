<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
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
            'name' => $this->name,
            'phone' => $this->phone,
            'address' => $this->address,
            'lat' => $this->lat,
            'long' => $this->long,
            'zone' => trans('zones.zoneSelections.'.$this->zone_id),
            'township' => new TownshipListResource($this->township),
        ];
    }
}
