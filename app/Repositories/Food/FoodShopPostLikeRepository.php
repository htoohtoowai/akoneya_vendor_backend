<?php

namespace App\Repositories\Food;

use App\Repositories\BaseRepository;
use App\Models\Foods\FoodShopPostLike;

class FoodShopPostLikeRepository extends BaseRepository
{
    public function __construct(FoodShopPostLike $model)
    {
        $this->model = $model;
        $this->perPage = config('enums.perPage');
    }

    public function getAllLikeByNextId($nextId, $postId)
    {
        $likeInfos = $this->model->where(function ($query) use ($nextId, $postId) {
            if ($nextId != 0) {
                $query->where('id', '<=', $nextId);
            }
            $query->where('food_shop_post_id', $postId);
        })->orderBy('id', 'DESC')->limit($this->perPage+ 1)->get();

        $totalCount = $likeInfos->count();

        if ($totalCount > $this->perPage) {
            $this->nextId = $likeInfos[$this->perPage]->id;
            unset($likeInfos[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        $likeCount = $this->model->where('food_shop_post_id', $postId)->count();

        return ["result" => $likeInfos,"nextId" =>$this->nextId,"likeCount" => $likeCount];
    }

}
