<?php

namespace App\Models\Foods;

use App\PersonalInformation;
use Illuminate\Database\Eloquent\Model;

class FoodShopPostComment extends Model
{
    protected $table = 'food_shop_post_comments';

    protected $guarded = [];

    const UPDATED_AT = null;

    public function customer()
    {
        return $this->belongsTo(PersonalInformation::class, 'customer_id', 'client_user_id');
    }
}
