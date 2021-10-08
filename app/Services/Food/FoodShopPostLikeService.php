<?php
namespace App\Services\Food;

use App\Exceptions\NotFoundException;
use App\Http\Utilities\HttpResponseUtility;
use App\Repositories\Food\FoodShopPostLikeRepository;
use App\Repositories\Food\FoodShopPostRepository;

class FoodShopPostLikeService
{
    public function __construct(FoodShopPostLikeRepository $postLikeRepo, FoodShopPostRepository $postRepo)
    {
        $this->postLikeRepo = $postLikeRepo;
        $this->postRepo = $postRepo;
        $this->serviceCategoryId = config('enums.serviceCategory.foodshop');
    }

    public function getLikeList($authUserId, $nextId, $postId)
    {
        $foodService = $this->postLikeRepo->checkAvailableServiceWithAuthId($this->serviceCategoryId, $authUserId);
        if(!$foodService) {
            throw new NotFoundException(trans('message.vendorServicePermission'));
        }
        $this->checkFoodshopPost($authUserId, $postId);
        return $this->postLikeRepo->getAllLikeByNextId($nextId, $postId);
    }

    public function checkFoodshopPost($authUserId, $postId)
    {
        $vendorUser = $this->postRepo->getUserInfo($authUserId);

        $foodShopPost = $this->postRepo->getBypostIdAndAuthId($postId, $vendorUser->vendor_id);
        if (!$foodShopPost) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        return $foodShopPost; 
    }
}
