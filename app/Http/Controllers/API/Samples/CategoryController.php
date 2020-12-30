<?php

namespace App\Http\Controllers\API\Samples;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Http\Requests\Samples\CreateCategoryRequest;
use App\Http\Requests\Samples\UpdateCategoryRequest;
use App\Repositories\ResponseRepository;
use App\Http\Resources\Samples\CategoryResourceCollection;

use App\Services\Samples\CategoryService;

class CategoryController extends Controller
{
    public function __construct(CategoryService $categoryService, ResponseRepository $responseRepo)
    {
        $this->categoryService = $categoryService;
        $this->responseRepo =$responseRepo;
    }
    public function getAll(Request $request)
    {
        $categories = $this->categoryService->getAllWithPagination($request->nextId);

        return $this->responseRepo->successResponse(new CategoryResourceCollection($categories['result'],$categories['nextId']) , $this->responseRepo->successStatusCode, $this->responseRepo->successMsg);
    }
    public function create(CreateCategoryRequest $request)
    {        
        $this->categoryService->create($request->mapper());

        return $this->responseRepo->successResponse(null, $this->responseRepo->successStatusCode, $this->responseRepo->successMsg);
    }
    public function update(UpdateCategoryRequest $request, $id)
    {   
        $this->categoryService->update($request->mapper(), $id);

        return $this->responseRepo->successResponse(null, $this->responseRepo->successStatusCode, $this->responseRepo->successMsg);
    }
    public function destroy($id)
    {
        $this->categoryService->destroy($id);

        return $this->responseRepo->successResponse(null, $this->responseRepo->successStatusCode, $this->responseRepo->successMsg);
    }
}
