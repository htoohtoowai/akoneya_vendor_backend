<?php
namespace App\Repositories;

use App\Repositories\BaseRepository;
use App\Models\Service\ServiceCategory;

class ServiceCategoryRepository extends BaseRepository
{
    public function __construct(ServiceCategory $model)
    {
        $this->model = $model;
    }
}
