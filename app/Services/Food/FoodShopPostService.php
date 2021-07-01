<?php

namespace App\Services\Food;

use App\Repositories\Food\FoodShopPostRepository;

class FoodShopPostService
{
    public function __construct(FoodShopPostRepository $foodShopPostRepo)
    {
        $this->foodShopPostRepo = $foodShopPostRepo;
    }

    public function getAllPostsWithPagination($authId, $nextId)
    {
        return $this->foodShopPostRepo->getAllPostsWithPagination($authId, $nextId);
    }

    public function create($request)
    {
        return $this->foodShopPostRepo->create($request);
    }

    public function update($request, $id)
    {
        return $this->foodShopPostRepo->update($request, $id);
    }

    public function delete($authId, $id)
    {
        return $this->foodShopPostRepo->deletePost($authId, $id);
    }
}
