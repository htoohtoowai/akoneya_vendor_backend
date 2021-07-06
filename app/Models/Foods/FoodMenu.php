<?php

namespace App\Models\Foods;

use Illuminate\Database\Eloquent\Model;
use App\Models\Foods\FoodMenuOption;

class FoodMenu extends Model
{
    protected $table = 'food_menus';

    protected $guarded = [];

    public $timestamps = false;
    
    public function menuOption()
    {
        return $this->hasMany(FoodMenuOption::class, 'food_menu_id', 'id');
    }
}
