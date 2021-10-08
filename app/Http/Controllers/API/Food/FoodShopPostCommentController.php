<?php

namespace App\Http\Controllers\API\Food;

use App\Http\Controllers\Controller;
use App\Http\Requests\Food\FoodPostCommentRequest;
use App\Http\Resources\Food\FoodPostCommentReplyCreateResource;
use App\Http\Resources\Food\FoodShopPostCommentCreateResource;
use App\Http\Resources\Food\FoodShopPostCommentResourceCollection;
use App\Http\Resources\Food\FoodShopPostReplyResourceCollection;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\Food\FoodShopPostCommentService;
use Illuminate\Http\Request;

class FoodShopPostCommentController extends Controller
{
    public function __construct(FoodShopPostCommentService $postCommentService, HttpResponseUtility $httpResponseUtility)
    {
        $this->postCommentService = $postCommentService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function createComment(FoodPostCommentRequest $request, $postId)
    {
        return $this->httpResponseUtility->createResponse(new FoodShopPostCommentCreateResource($this->postCommentService->createComment($request, $postId)));
    }

    public function getCommentList(Request $request, $id)
    {
        $data = $this->postCommentService->getCommentList($request->auth_user_id, $request->nextId, $id);

        return $this->httpResponseUtility->successResponse(new FoodShopPostCommentResourceCollection($data['result'], $data['nextId']));
    }

    public function createCommentReply(FoodPostCommentRequest $request, $postId, $commentId)
    {
        return $this->httpResponseUtility->createResponse(new FoodPostCommentReplyCreateResource($this->postCommentService->createCommentReply($request, $postId, $commentId)));
    }

    public function updateComment(FoodPostCommentRequest $request, $postId, $commentId)
    {
        return $this->httpResponseUtility->updateResponse(new FoodPostCommentReplyCreateResource($this->postCommentService->updateComment($request, $postId, $commentId)));
    }

    public function deleteComment(Request $request, $postId, $commentId)
    {
        return $this->httpResponseUtility->deleteResponse(['commentCount' => $this->postCommentService->deleteComment($request, $postId, $commentId)]);
    }

    public function getReplyList(Request $request, $postId, $commentId)
    {
        $replies = $this->postCommentService->getReplyList($request, $postId, $commentId);

        return $this->httpResponseUtility->successResponse(new FoodShopPostReplyResourceCollection($replies['result'], $replies['nextId']));
    }
}
