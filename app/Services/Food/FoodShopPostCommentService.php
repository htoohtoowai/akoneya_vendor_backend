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

    public function createComment($request, $postId)
    {
        $customerId = $this->checkPermissionAndGetCustomerId($postId, $request->auth_user_id);

        return $this->postCommentRepo->createComment($postId, $customerId, $request->comment);
    }

    public function getCommentList($authUserId, $nextId, $postId)
    {
        $this->checkPermissionAndGetCustomerId($postId, $authUserId);

        return $this->postCommentRepo->getAllCommentByNextId($nextId, $postId);
    }

    public function createCommentReply($request, $postId, $commentId)
    {
        $customerId = $this->checkPermissionAndGetCustomerId($postId, $request->auth_user_id);

        $comment = $this->postCommentRepo->getById($commentId);

        if (!$comment) {
            throw new NotFoundException(trans('message.commentNotFound'));
        }

        return $this->postCommentRepo->createCommentReply($postId, $commentId, $customerId, $request->comment);
    }

    public function updateComment($request, $postId, $commentId)
    {
        $customerId = $this->checkPermissionAndGetCustomerId($postId, $request->auth_user_id);

        $comment = $this->postCommentRepo->getByCustomerIdAndCommentId($commentId, $customerId);
        if (!$comment) {
            throw new NotFoundException(trans('message.commentNotFound'));
        }

        return $this->postCommentRepo->updateComment($comment, $request->comment);
    }

    public function deleteComment($request, $postId, $commentId)
    {
        $customerId = $this->checkPermissionAndGetCustomerId($postId, $request->auth_user_id);

        $comment = $this->postCommentRepo->getByCustomerIdAndCommentId($commentId, $customerId);
        if (!$comment) {
            throw new NotFoundException(trans('message.commentNotFound'));
        }

        return $this->postCommentRepo->deleteComment($postId, $commentId);
    }

    public function getReplyList($request, $postId, $commentId)
    {
        $this->checkPermissionAndGetCustomerId($postId, $request->auth_user_id);

        $comment = $this->postCommentRepo->getById($commentId);

        if (!$comment) {
            throw new NotFoundException(trans('message.commentNotFound'));
        }

        return $this->postCommentRepo->getReplyList($postId, $commentId, $request->nextId);
    }

    public function checkPermissionAndGetCustomerId($postId, $authUserId)
    {
        $foodService = $this->postCommentRepo->checkAvailableServiceWithAuthId($this->serviceCategoryId, $authUserId);
        if (!$foodService) {
            throw new NotFoundException(trans('message.vendorServicePermission'));
        }
        $vendorId = $this->postCommentRepo->getUserInfo($authUserId)->vendor_id;

        $this->checkFoodshopPost($vendorId, $postId);

        return $this->vendorRepo->getById($vendorId)->customer_id;
    }

    public function checkFoodshopPost($vendorId, $postId)
    {
        $foodShopPost = $this->postRepo->getBypostIdAndAuthId($postId, $vendorId);
        if (!$foodShopPost) {
            throw new NotFoundException(trans('message.postNotFound'));
        }

        return $foodShopPost;
    }
}
