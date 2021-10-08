<?php

namespace App\Repositories;

use App\Models\ClientNotificationCategory;

class ClientNotificationCategoryRepository extends BaseRepository
{
    public function __construct(ClientNotificationCategory $model)
    {
        $this->model = $model;
    }

    public function getModuleCodeByServiceId($id)
    {
       return $this->model->select('module_code')->where('id', $id)->first();
    }
}
