<?php

namespace App\Http\Controllers\API\Samples;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Http\Requests\Samples\CreateCategoryRequest;
use App\Http\Requests\Samples\UpdateCategoryRequest;
use App\Repositories\Samples\CategoryRepository;
use App\Repositories\ResponseRepository;
use App\Http\Resources\Samples\CategoryResourceCollection;

class CategoryController extends Controller
{
    public function __construct(CategoryRepository $categoryRepository, ResponseRepository $responseRepo)
    {
        $this->categoryRepository = $categoryRepository;
        $this->responseRepo =$responseRepo;
    }
    public function getAll(Request $request)
    {
        $categories = $this->categoryRepository->getPaginatedByNextId($request->nextId);

        return $this->responseRepo->successResponse(new CategoryResourceCollection($categories['result'],$categories['nextId']) , $this->responseRepo->successStatusCode, $this->responseRepo->successMsg);
    }
    public function create(CreateCategoryRequest $request)
    {        
        $this->categoryRepository->create($request->mapper());
        return $this->responseRepo->successResponse(null, $this->responseRepo->successStatusCode, $this->responseRepo->successMsg);
    }
    public function update(UpdateCategoryRequest $request, $id)
    {
        return $this->responseRepo->successResponse(null, $this->responseRepo->successStatusCode, $this->responseRepo->successMsg);
    }
    public function destroy($id)
    {
        return $this->responseRepo->successResponse(null, $this->responseRepo->successStatusCode, $this->responseRepo->successMsg);
    }
}
