<?php

namespace App\Repositories\Food;

use App\Repositories\BaseRepository;
use App\Models\Foods\FoodShopPostComment;

class FoodShopPostCommentRepository extends BaseRepository
{
    public function __construct(FoodShopPostComment $model)
    {
        $this->model = $model;
        $this->perPage = config('enums.perPage');
    }
    
    public function getAllCommentByNextId($nextId, $postId)
    {
        $commentInfos = $this->model->where(function ($query) use ($nextId, $postId) {
            if ($nextId != 0) {
                $query->where('id', '<=', $nextId);
            }
            $query->where('food_shop_post_id', $postId);
        })->orderBy('id', 'DESC')->limit($this->perPage+ 1)->get();

        $totalCount = $commentInfos->count();

        if ($totalCount > $this->perPage) {
            $this->nextId = $commentInfos[$this->perPage]->id;
            unset($commentInfos[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ["result" => $commentInfos,"nextId" =>$this->nextId];
    }
}
