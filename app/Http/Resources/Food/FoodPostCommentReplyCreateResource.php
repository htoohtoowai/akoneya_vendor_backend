<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\JsonResource;

class FoodPostCommentReplyCreateResource extends JsonResource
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
        return
        [
            'comment' => [
                'id' => $this->id,
                'customer' => [
                    'id' => optional($this->customer)->client_user_id,
                    'name' => optional($this->customer)->name,
                    'profile' => optional($this->customer)->image ? getFileUrlFromAkoneyaMedia(optional($this->customer)->image) : null,
                ],
                'comment' => $this->comment,
                'repliedCommentId' => (int) $this->replied_post_comment_id,
                'commentedAt' => strTo24hrFormat($this->created_at),
            ],
        ];
    }
}
