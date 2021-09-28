<?php
namespace App\Repositories\Food;
use App\Repositories\BaseRepository;
use App\Models\Foods\FoodOrderDetail;
use DB;

class FoodOrderDetailRepository extends BaseRepository{

    public function __construct(FoodOrderDetail $foodOrderModel){
        $this->foodOrderModel = $foodOrderModel;
        $this->nextId = 0;
        $this->perPage = config('enums.perPage');
    }

    public function getOrderDetailByOrderId($orderIds,$request)
    {
        $OrderQuery = $this->foodOrderModel->whereIn('order_id',$orderIds)
                    ->select('food_menu_id',DB::raw('SUM(total_price) as total_prices'),DB::raw('SUM(qty) as order_count'))
                    ->where(function ($query) use ($request){
                        if ($request->nextId != 0) {
                            $query->where('food_menu_id', '<=', $request->nextId);
                        }
                    })
                    ->groupBy('food_menu_id');
        if($request->sortBy == config('enums.foodShop.sortingForReport.amount')){
            $OrderQuery = $OrderQuery->orderBy('total_prices','desc');
        }else{
            $OrderQuery = $OrderQuery->orderBy('order_count','desc');
        }          
        $getAll = $OrderQuery->limit($this->perPage + 1)
                    ->get();
        $totalCount = $getAll->count();

        if ($totalCount > $this->perPage) {
            $this->nextId = $getAll[$this->perPage]->id;
            unset($getAll[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ['result' => $getAll, 'nextId' => $this->nextId];

    }

}