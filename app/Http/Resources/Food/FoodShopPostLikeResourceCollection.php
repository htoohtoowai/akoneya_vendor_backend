<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\ResourceCollection;

class FoodShopPostLikeResourceCollection extends ResourceCollection
{
    private $pagination, $nextId, $likeCount;

    public function __construct($resource, $nextId, $likeCount)
    {   
        $this->nextId = $nextId;
        $this->likeCount = $likeCount;
    
        $this->pagination = [
            'nextId' => $this->nextId
        ];

        parent::__construct($resource);
    }

    public function toArray($request)
    {
        return [
            "likeCount" => $this->likeCount,
            'likedUsers' => $this->collection,
            'pagination' => $this->pagination
        ];    
    }
}
