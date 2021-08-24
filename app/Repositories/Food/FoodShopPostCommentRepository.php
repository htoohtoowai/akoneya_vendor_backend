<?php

namespace App\Repositories\Food;

use App\Models\Foods\FoodShopPostComment;
use App\Repositories\BaseRepository;

class FoodShopPostCommentRepository extends BaseRepository
{
    public function __construct(FoodShopPostComment $model)
    {
        $this->model = $model;
        $this->perPage = config('enums.perPage');
    }

    public function createComment($postId, $customerId, $comment)
    {
        return $this->model->create([
            'customer_id' => $customerId,
            'food_shop_post_id' => $postId,
            'comment' => $comment,
        ]);
    }

    public function getAllCommentByNextId($nextId, $postId)
    {
        $commentInfos = $this->model->where('replied_post_comment_id', null)->where(function ($query) use ($nextId, $postId) {
            if ($nextId != 0) {
                $query->where('id', '<=', $nextId);
            }
            $query->where('food_shop_post_id', $postId);
        })->orderBy('id', 'DESC')->limit($this->perPage + 1)->get();

        $totalCount = $commentInfos->count();

        if ($totalCount > $this->perPage) {
            $this->nextId = $commentInfos[$this->perPage]->id;
            unset($commentInfos[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        foreach ($commentInfos as $commentInfo) {
            $reply = $this->model->where('food_shop_post_id', $postId)->where('replied_post_comment_id', $commentInfo->id)->orderby('id', 'Desc')
            ->get();
            $replyCount = $reply->count();

            $commentInfo->replyCount = $replyCount;
            $commentInfo->reply = $reply->first();
        }

        return ['result' => $commentInfos, 'nextId' => $this->nextId];
    }

    public function createCommentReply($postId, $commentId, $customerId, $comment)
    {
        return $this->model->create([
            'customer_id' => $customerId,
            'food_shop_post_id' => $postId,
            'replied_post_comment_id' => $commentId,
            'comment' => $comment,
        ]);
    }

    public function updateComment($comment, $requestComment)
    {
        $comment->update([
            'comment' => $requestComment,
        ]);

        return $comment;
    }

    public function getByCustomerIdAndCommentId($commentId, $customerId)
    {
        return $this->model->where('id', $commentId)->where('customer_id', $customerId)->first();
    }

    public function getReplyList($postId, $commentId, $nextId)
    {
        $replies = $this->model->where('food_shop_post_id', $postId)
                        ->where(function ($query) use ($nextId) {
                            if ($nextId != 0) {
                                $query->where('id', '<=', $nextId);
                            }
                        })
                        ->where('replied_post_comment_id', $commentId)
                        ->orderBy('id', 'DESC')->limit($this->perPage + 1)->get();
        $totalCount = $replies->count();

        if ($totalCount > $this->perPage) {
            $this->nextId = $replies[$this->perPage]->id;
            unset($replies[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ['result' => $replies, 'nextId' => $this->nextId];
    }

    public function deleteComment($postId, $commentId)
    {
        $this->delete($commentId);

        return $this->model->where('food_shop_post_id', $postId)->count();
    }
}
