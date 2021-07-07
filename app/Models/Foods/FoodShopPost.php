<?php

namespace App\Models\Foods;

use Illuminate\Database\Eloquent\Model;

class FoodShopPost extends Model
{
    protected $table = 'food_shop_posts';

    protected $guarded = [];

    const UPDATED_AT = null;

    public function media()
    {
        return $this->hasMany(FoodShopPostMedia::class, 'food_shop_post_id', 'id');
    }
}
