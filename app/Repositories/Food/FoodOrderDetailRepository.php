<?php
namespace App\Repositories\Food;
use App\Repositories\BaseRepository;
use App\Models\Foods\FoodOrderDetail;
use DB;

class FoodOrderDetailRepository extends BaseRepository{

    public function __construct(FoodOrderDetail $foodOrderModel){
        $this->foodOrderModel = $foodOrderModel;
    }

    public function getOrderDetailByOrderId($orderIds)
    {

        return $this->foodOrderModel->whereIn('order_id',$orderIds)
                    ->select('food_menu_id','price',DB::raw('SUM(total_price) as total_prices'),DB::raw('SUM(qty) as order_count'))
                    ->groupBy('food_menu_id')
                    ->orderBy('order_count','desc')
                    ->get();
    }

}