<?php

namespace App\Http\Resources\Comment;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\UserResource;

class OrderCommentResource extends JsonResource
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
            'comment' => $this->comment,
            'createdAt' => strTo24hrFormat($this->created_at),
            'vendor' => [
                'id' => $this->vendor->id,
                'name' => $this->vendor->name,
                'profile' => getFileUrlFromAkoneyaMedia($this->vendor->profile_image)
            ]
        ];
    }
}
