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
            'zone' => trans('zones.zoneSelections.'.$this->zone_id.'.name'),
            'township' => changeLanguage($request, $this->township->township_name, $this->township->township_name_mm, $this->township->township_name_zh),
        ];
    }
}
