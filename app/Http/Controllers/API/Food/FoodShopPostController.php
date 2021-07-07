<?php

namespace App\Http\Controllers\API\Food;

use App\Http\Controllers\Controller;
use App\Http\Requests\Food\FoodShopPostCreateRequest;
use App\Http\Requests\Food\FoodShopPostUpdateRequest;
use App\Http\Resources\Food\FoodShopPostDetailsResource;
use App\Http\Resources\Food\FoodShopPostResourceCollection;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\Food\FoodShopPostService;
use Illuminate\Http\Request;

class FoodShopPostController extends Controller
{
    public function __construct(FoodShopPostService $foodShopPostService, HttpResponseUtility $httpResponseUtility)
    {
        $this->foodShopPostService = $foodShopPostService;
        $this->httpResponseUtility = $httpResponseUtility;
        $this->nextId = null;
    }

    public function getAllPostsWithPagination(Request $request)
    {
        $data = $this->foodShopPostService->getAllPostsWithPagination($request->auth_user_id, $request->nextId);

        if (empty($data)) {
            return $this->httpResponseUtility->successResponse(new FoodShopPostResourceCollection($data, $this->nextId));
        }

        return $this->httpResponseUtility->successResponse(new FoodShopPostResourceCollection($data['result'], $data['nextId']));
    }

    public function create(FoodShopPostCreateRequest $request)
    {
        $this->foodShopPostService->create($request);

        return $this->httpResponseUtility->createResponse();
    }

    public function update(FoodShopPostUpdateRequest $request, $id)
    {
        $this->foodShopPostService->update($request, $id);

        return $this->httpResponseUtility->updateResponse();
    }

    public function show(Request $request, $id)
    {
       $post = $this->foodShopPostService->show($request, $id);

       return  $this->httpResponseUtility->successResponse(new FoodShopPostDetailsResource($post));
    }

    public function delete(Request $request, $id)
    {
        $this->foodShopPostService->delete($request->auth_user_id, $id);

        return $this->httpResponseUtility->deleteResponse();
    }
}
