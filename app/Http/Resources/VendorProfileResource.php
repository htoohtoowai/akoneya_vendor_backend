<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VendorProfileResource extends JsonResource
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
            'vendorUserInfo' => [
                'id' => $this->id,
                'name'=> $this->name,
                'email'=> $this->email ?? null,
                'phone'=> $this->phone ?? null,
            ],
            'vendorInfo' => [
                'id' => $this->vendor->id,
                'remainingPoint'=> "1000",
                'name'=> $this->vendor->name,
                'email'=> $this->vendor->email ?? null,
                'phone'=> $this->vendor->phone ?? null,
                'address'=> $this->vendor->address ?? null,
            ],
           
        ];
    }
}
