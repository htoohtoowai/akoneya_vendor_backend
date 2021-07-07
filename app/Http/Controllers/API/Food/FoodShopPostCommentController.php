<?php

namespace App\Http\Controllers\API\Food;

use App\Http\Resources\Food\FoodShopPostCommentResourceCollection;
use App\Http\Utilities\HttpResponseUtility;
use App\Http\Controllers\Controller;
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
}