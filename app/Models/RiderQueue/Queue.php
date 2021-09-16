<?php

namespace App\Models\RiderQueue;

use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    protected $table = 'queues';

    protected $guarded = [];

    public $timestamps = false;
}
