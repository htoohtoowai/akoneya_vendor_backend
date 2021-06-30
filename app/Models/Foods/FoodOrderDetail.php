<?php

namespace App\Models\Foods;

use Illuminate\Database\Eloquent\Model;

class FoodOrderDetail extends Model
{
    protected $table = 'food_order_details';

    protected $guarded = [];

    public $timestamps = false;
}
