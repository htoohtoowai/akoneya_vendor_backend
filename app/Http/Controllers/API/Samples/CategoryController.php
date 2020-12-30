<?php

namespace App\Http\Controllers\API\Samples;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Http\Requests\Samples\CreateCategoryRequest;
use App\Http\Requests\Samples\UpdateCategoryRequest;
use App\Http\Resources\Samples\CategoryResourceCollection;
use App\Services\Samples\CategoryService;
use App\Http\Utilities\HttpResponseUtility;

class CategoryController extends Controller
{
    public function __construct(CategoryService $categoryService,HttpResponseUtility $httpResponseUtility)
    {
        $this->categoryService = $categoryService;
        $this->httpResponseUtility = $httpResponseUtility;
    }
    public function getAll(Request $request)
    {
        $categories = $this->categoryService->getAllWithPagination($request->nextId);

        return $this->httpResponseUtility->successResponse(new CategoryResourceCollection($categories['result'],$categories['nextId']) , $this->httpResponseUtility->successStatusCode, $this->httpResponseUtility->successMsg);
    }
    public function create(CreateCategoryRequest $request)
    {        
        $this->categoryService->create($request->mapper());

        return $this->httpResponseUtility->createResponse();
    }
    public function update(UpdateCategoryRequest $request, $id)
    {   
        $this->categoryService->update($request->mapper(), $id);

        return $this->httpResponseUtility->updateResponse();
    }
    public function destroy($id)
    {
        $this->categoryService->destroy($id);

        return $this->httpResponseUtility->deleteResponse();
    }
}
