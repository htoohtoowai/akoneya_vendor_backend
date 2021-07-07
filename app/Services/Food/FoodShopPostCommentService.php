<?php
namespace App\Services\Food;

use App\Exceptions\NotFoundException;
use App\Http\Utilities\HttpResponseUtility;
use App\Repositories\Food\FoodShopPostCommentRepository;
use App\Repositories\Food\FoodShopPostRepository;

class FoodShopPostCommentService
{
    public function __construct(FoodShopPostCommentRepository $postCommentRepo, FoodShopPostRepository $postRepo)
    {
        $this->postCommentRepo = $postCommentRepo;
        $this->postRepo = $postRepo;
        $this->serviceCategoryId = config('enums.serviceCategory.foodshop');
    }

    public function getCommentList($authUserId, $nextId, $postId)
    {
        $foodService = $this->postCommentRepo->checkAvailableServiceWithAuthId($this->serviceCategoryId, $authUserId);
        if(!$foodService) {
            throw new NotFoundException(trans('message.vendorServicePermission'));
        }
        $this->checkFoodshopPost($authUserId, $postId);
        return $this->postCommentRepo->getAllCommentByNextId($nextId, $postId);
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
