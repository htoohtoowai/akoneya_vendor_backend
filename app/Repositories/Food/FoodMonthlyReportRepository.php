<?php

namespace App\Repositories\Food;

use App\Models\Order;
use App\Models\Foods\FoodShopCategory;
use App\Repositories\BaseRepository;
use App\User;
use Carbon\Carbon;
use DB;
use App\Exports\FoodShopExport;
use App\Exports\FoodOrderExport;
use Maatwebsite\Excel\Facades\Excel;
class FoodMonthlyReportRepository extends BaseRepository
{
    public function __construct(FoodShopCategory $foodCategoryModel,Order $orderModel)
    {
        $this->foodCategoryModel = $foodCategoryModel;
        $this->orderModel = $orderModel;
        $this->nextId = 0;
        $this->perPage = config('enums.perPage');
    }

    public function getMonthlyReportMenu($request,$filter)
    {
        $query = $this->orderModel->where('service_category_id',config('enums.serviceCategory.foodshop'))
                ->join('food_order_details','food_order_details.order_id','=','orders.id')
                ->join('food_menus','food_menus.id','=','food_order_details.food_menu_id')
                ->select('food_menus.*',DB::raw('SUM(qty) as order_count'))
                ->groupBy('food_menu_id')
                ->filter($filter);
        if(!$request->date){
            $query->whereMonth('created_at',Carbon::now()->month);
        }else{
            $getMonth = Carbon::createFromFormat('Y-m',$request->date);
            $query->whereMonth('created_at',$getMonth->month);
            $query->whereYear('created_at',$getMonth->year);
        }
        return $query->orderBy('order_count','desc')->get();
    }

    public function getFoodCategoryById($id)
    {
        return $this->foodCategoryModel->find($id);
    }

    public function getMonthlyReportByMenuId($menuId,$request,$filter)
    {
        $query = $this->orderModel->where('service_category_id',config('enums.serviceCategory.foodshop'))
                ->join('food_order_details','food_order_details.order_id','=','orders.id')
                ->join('food_menus','food_menus.id','=','food_order_details.food_menu_id')
                ->where('food_menus.id','=',$menuId)
                ->select('food_order_details.*','orders.created_at')
                ->filter($filter);
                if(!$request->date){
                    $query->whereMonth('created_at',Carbon::now()->month);
                }else{
                    $getMonth = Carbon::createFromFormat('Y-m',$request->date);
                    $query->whereMonth('created_at',$getMonth->month);
                    $query->whereYear('created_at',$getMonth->year);
                }
        $getAll = $query->orderBy('created_at')->get();
              
        foreach ($getAll as $key => $data) {
            $getAll[$key]->createdAt = Carbon::parse($data->created_at)->format('Y-m-d');
        }

        $groupByData = $getAll->groupBy('createdAt');
        $resultData=[];
        $indexOne = 0;
        foreach ($groupByData as  $data) {
         
           foreach ($data as $indexTwo => $res) {

                $resultData[$indexOne] =  $res;
           }
           $resultData[$indexOne]['totalQty'] = $data->sum('qty');
           $resultData[$indexOne]['totalAmount'] = $data->sum('total_price');
           $indexOne++;
        }
    
        return ['resultData' => $resultData,'getAll' => $getAll];
    }

    public function getMonthlyOrderListByMenuId($menuId,$request,$date,$filter)
    {
        
        $orderDay =  Carbon::parse($date.'-'.$request->orderDay)->format('Y-m-d');
        // $this->export();
        return $this->orderModel->where('service_category_id',config('enums.serviceCategory.foodshop'))
        ->join('food_order_details','food_order_details.order_id','=','orders.id')
        ->join('food_menus','food_menus.id','=','food_order_details.food_menu_id')
        ->where('food_menus.id','=',$menuId)
        ->whereDate('orders.created_at',$orderDay)
        ->select('orders.*','orders.created_at')
        ->filter($filter)->orderBy('orders.id','desc')->get();

    }

    public function export() 
    {
        return Excel::download(new FoodOrderExport, 'foodShop.xlsx');
        // return Excel::store(new FoodShopExport, 'foodShops.xlsx', 's3');
        // return (new FoodOrderExport(2018))->download('invoices.xlsx');
    }
}
