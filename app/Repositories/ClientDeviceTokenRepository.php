<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use App\Models\ClientDeviceToken;

class ClientDeviceTokenRepository extends BaseRepository
{
    public function __construct(ClientDeviceToken $model)
    {
        $this->model = $model;
    }
    public function getTokenByCustomerId($customerId)
    {
        return $this->model->where('client_user_id', $customerId)->where('device_token', '<>', null)->pluck('device_token')->all();
    }
}
