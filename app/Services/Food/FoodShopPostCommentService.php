<?php

namespace App\Services\Food;

use App\Exceptions\NotFoundException;
use App\Repositories\Food\FoodShopPostCommentRepository;
use App\Repositories\Food\FoodShopPostRepository;
use App\Repositories\VendorServices\VendorRepository;

class FoodShopPostCommentService
{
    public function __construct(FoodShopPostCommentRepository $postCommentRepo, FoodShopPostRepository $postRepo, VendorRepository $vendorRepo)
    {
        $this->postCommentRepo = $postCommentRepo;
        $this->postRepo = $postRepo;
        $this->vendorRepo = $vendorRepo;
        $this->serviceCategoryId = config('enums.serviceCategory.foodshop');
    }

    public function getCommentList($authUserId, $nextId, $postId)
    {
        $foodService = $this->postCommentRepo->checkAvailableServiceWithAuthId($this->serviceCategoryId, $authUserId);
        if (!$foodService) {
            throw new NotFoundException(trans('message.vendorServicePermission'));
        }
        $vendorId = $this->postRepo->getUserInfo($authUserId)->vendor_id;
        $this->checkFoodshopPost($vendorId, $postId);

        return $this->postCommentRepo->getAllCommentByNextId($nextId, $postId);
    }

    public function createCommentReply($request, $postId, $commentId)
    {
        $vendorId = $this->postCommentRepo->getUserInfo($request->auth_user_id)->vendor_id;

        $this->checkFoodshopPost($vendorId, $postId);
        $customerId = $this->vendorRepo->getById($vendorId)->customer_id;

        $this->postCommentRepo->createCommentReply($postId, $commentId, $customerId, $request->comment);
    }

    public function updateComment($request, $postId, $commentId)
    {
        $vendorId = $this->postCommentRepo->getUserInfo($request->auth_user_id)->vendor_id;

        $this->checkFoodshopPost($vendorId, $postId);
        $customerId = $this->vendorRepo->getById($vendorId)->customer_id;
        $comment = $this->postCommentRepo->getByCustomerIdAndCommentId($commentId, $customerId);
        if (!$comment) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $this->postCommentRepo->updateComment($comment, $request->comment);
    }

    public function deleteComment($request, $postId, $commentId)
    {
        $vendorId = $this->postCommentRepo->getUserInfo($request->auth_user_id)->vendor_id;

        $this->checkFoodshopPost($vendorId, $postId);
        $customerId = $this->vendorRepo->getById($vendorId)->customer_id;
        $comment = $this->postCommentRepo->getByCustomerIdAndCommentId($commentId, $customerId);
        if (!$comment) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $this->postCommentRepo->delete($commentId);
    }

    public function checkFoodshopPost($vendorId, $postId)
    {
        $foodShopPost = $this->postRepo->getBypostIdAndAuthId($postId, $vendorId);
        if (!$foodShopPost) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return $foodShopPost;
    }
}
