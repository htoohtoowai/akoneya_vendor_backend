<?php

namespace App\Http\Controllers\API\Food;

use App\Http\Controllers\Controller;
use App\Http\Requests\Food\FoodPostCommentRequest;
use App\Http\Resources\Food\FoodShopPostCommentResourceCollection;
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

    public function getCommentList(Request $request, $id)
    {
        $data = $this->postCommentService->getCommentList($request->auth_user_id, $request->nextId, $id);
        if (empty($data)) {
            $comments = new FoodShopPostCommentResourceCollection($data, null);
        } else {
            $comments = new FoodShopPostCommentResourceCollection($data['result'], $data['nextId']);
        }

        return $this->httpResponseUtility->successResponse($comments);
    }

    public function createCommentReply(FoodPostCommentRequest $request, $postId, $commentId)
    {
        $this->postCommentService->createCommentReply($request, $postId, $commentId);

        return $this->httpResponseUtility->createResponse();
    }

    public function updateComment(FoodPostCommentRequest $request, $postId, $commentId)
    {
        $this->postCommentService->updateComment($request, $postId, $commentId);

        return $this->httpResponseUtility->updateResponse();
    }

    public function deleteComment(Request $request, $postId, $commentId)
    {
        $this->postCommentService->deleteComment($request, $postId, $commentId);

        return $this->httpResponseUtility->deleteResponse();
    }
}
