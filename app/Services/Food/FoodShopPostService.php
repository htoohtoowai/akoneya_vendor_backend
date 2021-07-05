<?php

namespace App\Services\Food;

use App\Exceptions\NotFoundException;
use App\Exceptions\BadRequestException;
use App\Repositories\Food\FoodShopPostRepository;

class FoodShopPostService
{
    public function __construct(FoodShopPostRepository $foodShopPostRepo)
    {
        $this->foodShopPostRepo = $foodShopPostRepo;
        $this->foodShopServiceCategoryId = config('enums.serviceCategory.foodshop');
    }

    public function getAllPostsWithPagination($authId, $nextId)
    {
        $this->checkAvailableServicePermission($this->foodShopServiceCategoryId, $authId);

        return $this->foodShopPostRepo->getAllPostsWithPagination($authId, $nextId);
    }

    public function create($request)
    {
        $this->checkAvailableServicePermission($this->foodShopServiceCategoryId, $request->auth_user_id);

        return $this->foodShopPostRepo->create($request);
    }
    
    public function update($request, $id)
    {
        $this->checkAvailableServicePermission($this->foodShopServiceCategoryId, $request->auth_user_id);

        return $this->foodShopPostRepo->update($request, $id);
    }

    public function show($request, $id)
    {
        $this->checkAvailableServicePermission($this->foodShopServiceCategoryId, $request->auth_user_id);

        $vendorUser = $this->foodShopPostRepo->getUserInfo($request->auth_user_id);

        $foodShopPost = $this->foodShopPostRepo->getBypostIdAndAuthId($id, $vendorUser->vendor_id);
        if (!$foodShopPost) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        return $this->foodShopPostRepo->getPostDetails($foodShopPost);
    }

    public function delete($authId, $id)
    {
        $this->checkAvailableServicePermission($this->foodShopServiceCategoryId, $authId);

        return $this->foodShopPostRepo->deletePost($authId, $id);
    }

    public function checkAvailableServicePermission($foodShopServiceCategoryId, $authId)
    {
        $avaService = $this->foodShopPostRepo->checkAvailableServiceWithAuthId($foodShopServiceCategoryId, $authId);

        if (!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
    }
}
