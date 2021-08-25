<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class FoodShopPostCommentResource extends JsonResource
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
            'vendorId' => $this->getVendor($this->customer_id) ?? null,
            'customer' => [
                'id' => optional($this->customer)->client_user_id,
                'name' => optional($this->customer)->name,
                'profile' => optional($this->customer)->image ? getFileUrlFromAkoneyaMedia(optional($this->customer)->image) : null,
            ],
            'comment' => $this->comment,
            'commentedAt' => strTo24hrFormat($this->created_at),
            'replyCount' => $this->replyCount,
            'reply' => new FoodShopPostReplyResource($this->reply),
        ];
    }
}
