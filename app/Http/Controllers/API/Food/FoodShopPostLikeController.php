<?php

namespace App\Http\Controllers\API\Food;

use App\Http\Resources\Food\FoodShopPostLikeResourceCollection;
use App\Http\Utilities\HttpResponseUtility;
use App\Http\Controllers\Controller;
use App\Services\Food\FoodShopPostLikeService;
use Illuminate\Http\Request;

class FoodShopPostLikeController extends Controller
{
    public function __construct(FoodShopPostLikeService $postLikeService, HttpResponseUtility $httpResponseUtility)
    {
        $this->postLikeService = $postLikeService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function getLikeList(Request $request, $id)
    {
        $data = $this->postLikeService->getLikeList($request->auth_user_id, $request->nextId, $id);
        if (empty($data)) {
            $likes = new FoodShopPostLikeResourceCollection($data, null, null);
        } else {
            $likes = new FoodShopPostLikeResourceCollection($data['result'], $data['nextId'], $data['likeCount']);
        }
        return $this->httpResponseUtility->successResponse($likes);
    }
}