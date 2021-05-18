<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorDeviceToken extends Model
{
    protected $table = 'vendor_device_tokens';

    protected $guarded = [];

    public $timestamps = false;
}
