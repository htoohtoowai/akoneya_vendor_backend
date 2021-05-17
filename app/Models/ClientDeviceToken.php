<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientDeviceToken extends Model
{
    protected $table = 'client_device_tokens';

    protected $guarded = [];

    public $timestamps = false;
}
