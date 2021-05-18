<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'name'=> $this->name,
            'profile' => getFileUrlFromAkoneyaMedia($this->profile_image),
            'loginType' => $this->login_type,
            'email' => $this->email ?? "",
            'phone' => $this->phone ?? "",
            'vendorId'=>$this->vendor->id,
            'vendorName'=>$this->vendor->name,
            'isIndividual'=>($this->vendor->is_individual==1) ? true:false
        ];
    }
}
