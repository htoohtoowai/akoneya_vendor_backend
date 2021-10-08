<?php

namespace App\Models\Foods;

use Illuminate\Database\Eloquent\Model;

class FoodMenu extends Model
{
    protected $table = 'food_menus';

    protected $guarded = [];

    public $timestamps = false;

    public function menuOption()
    {
        return $this->hasMany(FoodMenuOption::class, 'food_menu_id', 'id');
    }

    public function foodCategory()
    {
        return $this->belongsTo(FoodShopCategory::class, 'food_shop_category_id', 'id');
    }

    public function menuAddon()
    {
        return $this->hasMany(FoodMenuAddon::class, 'food_menu_id', 'id');
    }

    public function scopeFilter($query, $filters)
    {
        $filters->apply($query);
    }
}
