<?php

namespace App\Http\Resources\Service;

use Illuminate\Http\Resources\Json\JsonResource;

class AreaCreateResource extends JsonResource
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
            'serviceCategory' => $this->serviceCategory->name,
            'vendor' => $this->vendor->name,
            'zone' => config('zones.zoneSelections.'.$this->zone_id.'.name'),
            'township' => $this->township->township_name,
        ];
    }
}
