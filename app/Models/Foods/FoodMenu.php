<?php

namespace App\Models\Foods;

use Illuminate\Database\Eloquent\Model;

class FoodMenu extends Model
{
    protected $table = 'food_menus';

    protected $guarded = [];

    public $timestamps = false;
}
