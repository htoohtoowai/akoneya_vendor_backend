<?php
namespace App\Repositories\Samples;
use App\Repositories\BaseRepository;
use App\Models\Samples\Post;

class PostRepository extends BaseRepository
{
    public function __construct(Post $model)
    {
        $this->model = $model;
    }
}