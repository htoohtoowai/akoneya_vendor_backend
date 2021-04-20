<?php

namespace App\Http\Controllers\API\Samples;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Samples\CreatePostRequest;
use App\Http\Requests\Samples\UpdatePostRequest;
use App\Repositories\Samples\CategoryRepository;
use App\Repositories\Samples\PostRepository;
use App\Repositories\ResponseRepository;


class PostController extends Controller
{
    public function __construct(CategoryRepository $categoryRepository,PostRepository $postRepository, ResponseRepository $responseRepo)
    {
        $this->categoryRepository = $categoryRepository;
        $this->postRepository = $postRepository;
        $this->responseRepo =$responseRepo;
    }
    public function getAll()
    {
        return $this->responseRepo->successResponse(null, $this->responseRepo->successStatusCode, $this->responseRepo->successMsg);
    }
    public function getPostByCategoryId($id)
    {
        return $this->categoryRepository->getById($id);

        return $this->responseRepo->successResponse(null, $this->responseRepo->successStatusCode, $this->responseRepo->successMsg);
    }
    public function create(CreatePostRequest $request)
    {
        return $this->responseRepo->successResponse(null, $this->responseRepo->successStatusCode, $this->responseRepo->successMsg);
    }
    public function update(UpdatePostRequest $request, $id)
    {
        return $this->responseRepo->successResponse(null, $this->responseRepo->successStatusCode, $this->responseRepo->successMsg);
    }
    public function destroy($id)
    {
        return $this->responseRepo->successResponse(null, $this->responseRepo->successStatusCode, $this->responseRepo->successMsg);
    }
}
