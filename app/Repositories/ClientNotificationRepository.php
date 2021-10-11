<?php

namespace App\Repositories;

use App\Models\ClientNotificationCategory;
use App\Models\ClientNotification;

class ClientNotificationRepository extends BaseRepository
{
    public function __construct(ClientNotification $model)
    {
        $this->model = $model;
    }
}
