<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use App\Models\RiderDeviceToken;

class RiderDeviceTokenRepository extends BaseRepository
{
    public function __construct(RiderDeviceToken $model)
    {
        $this->model = $model;
    }
    public function getTokenByRiderId($riderId)
    {
        return $this->model->where('rider_id', $riderId)->where('device_token', '<>', null)->pluck('device_token')->all();
    }
}
