<?php
namespace App\Repositories\Samples;
use App\Repositories\BaseRepository;
use App\Models\Samples\Category;

class CategoryRepository extends BaseRepository
{
    public function __construct(Category $model)
    {
        $this->model = $model;
    }
}