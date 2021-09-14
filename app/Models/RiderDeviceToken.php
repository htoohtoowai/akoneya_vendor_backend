<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiderDeviceToken extends Model
{
    protected $table = 'rider_device_tokens';

    protected $guarded = [];

    public $timestamps = false;
}
