<?php

namespace App\Models\Foods;

use Illuminate\Database\Eloquent\Model;

class FoodShopPostLike extends Model
{
    protected $table = 'food_shop_post_likes';

    protected $guarded = [];

    public $timestamps = false;
}
