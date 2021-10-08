<?php

namespace App\Models\Foods;

use App\Models\Order;

use Illuminate\Database\Eloquent\Model;

class FoodOrderDetail extends Model
{
    protected $table = 'food_order_details';

    protected $guarded = [];

    public $timestamps = false;

    public function foodMenu()
    {
        return $this->belongsTo(FoodMenu::class, 'food_menu_id', 'id');
    }
    public function menuOption()
    {
        return $this->belongsTo(FoodMenuOption::class, 'option_id', 'id');
    }

    public function Order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }

    public function getAddOnsByIds($addOns)
    {
        return FoodMenuAddon::select("name","price")->whereIn('id',$addOns)->get();
    }
}
