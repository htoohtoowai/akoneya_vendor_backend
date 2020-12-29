<?php
namespace App\Repositories\Samples;
use App\Repositories\BaseRepository;
use App\Models\Samples\Category;
use App\Repositories\ResponseRepository;

class CategoryRepository extends BaseRepository
{
    public function __construct(Category $model,ResponseRepository $responseRepo)
    {
        $this->model = $model;
        $this->responseRepo = $responseRepo;
    }
}