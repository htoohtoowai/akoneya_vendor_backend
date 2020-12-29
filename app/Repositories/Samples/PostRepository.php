<?php
namespace App\Repositories\Samples;
use App\Repositories\BaseRepository;
use App\Repositories\ResponseRepository;
use App\Models\Samples\Category;
use App\Models\Samples\Post;

class PostRepository extends BaseRepository
{
    public function __construct(Post $model,ResponseRepository $responseRepo)
    {
        $this->model = $model;
        $this->responseRepo = $responseRepo;
    }
}