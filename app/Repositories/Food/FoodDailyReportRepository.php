<?php

namespace App\Repositories\Food;

use App\Repositories\BaseRepository;
use App\Models\Foods\FoodShopCategory;
use App\Models\Order;
use Carbon\Carbon;
use DB;
use App\Exports\FoodDailyExport;
use Maatwebsite\Excel\Facades\Excel;

class FoodDailyReportRepository extends BaseRepository {

    public function __construct(FoodShopCategory $foodCategoryModel,Order $orderModel)
    {
        $this->foodCategoryModel = $foodCategoryModel;
        $this->orderModel = $orderModel;
        $this->nextId = 0;
        $this->perPage = config('enums.perPage');
    }

    public function getDailyReportMenu($request,$filter)
    {
        $query = $this->orderModel->where('service_category_id',config('enums.serviceCategory.foodshop'))
                ->join('food_order_details','food_order_details.order_id','=','orders.id')
                ->join('food_menus','food_menus.id','=','food_order_details.food_menu_id')
                ->select('food_menus.*',DB::raw('SUM(qty) as order_count'))
                ->groupBy('food_menu_id')
                ->filter($filter);
        if(!$request->date){
            $query->whereDate('created_at',Carbon::today());
        }else{
            $query->whereDate('created_at',$request->date);
        }
        return $query->orderBy('order_count','desc')->get();
    }

    public function getFoodCategoryById($id)
    {
        return $this->foodCategoryModel->find($id);
    }

    public function getDailyReportByMenuId($menuId,$request,$filter)
    {
        $resultData = [];
        $totalQty = 0;
        $query = $this->orderModel->where('service_category_id',config('enums.serviceCategory.foodshop'))
                ->join('food_order_details','food_order_details.order_id','=','orders.id')
                ->join('food_menus','food_menus.id','=','food_order_details.food_menu_id')
                ->where('food_menus.id','=',$menuId)
                ->select('food_order_details.*','orders.created_at')
                ->filter($filter);
                if(!$request->date){
                    $query->whereDate('created_at',Carbon::today());
                }else{
                    $query->whereDate('created_at',$request->date);
                }
        $getAll = $query->orderBy('created_at')->get();
        foreach ($getAll as $key => $data) {
            $getAll[$key]->createdAt = Carbon::parse($data->created_at)->format('Y-m-d H:i');
        }

        $groupByData = $getAll->groupBy('createdAt');
        $indexOne = 0;
        foreach ($groupByData as  $data) {
         
           foreach ($data as $indexTwo => $res) {

                $resultData[$indexOne] =  $res;
           }
           $resultData[$indexOne]['totalQty'] = $data->sum('qty');
           $resultData[$indexOne]['totalAmount'] = $data->sum('total_price');
           $indexOne++;
        }
        return ['resultData' => $resultData , 'getAll' => $getAll];
        
    }

    public function getDailyOrderListByMenuId($menuId,$request,$date,$filter)
    {
        
        $start =  Carbon::parse($date.' '.$request->time)->format('Y-m-d H:i');
        $end = Carbon::parse($date.' '.$request->time)->addMinute()->format('Y-m-d H:i');
     
        return $this->orderModel->where('service_category_id',config('enums.serviceCategory.foodshop'))
        ->join('food_order_details','food_order_details.order_id','=','orders.id')
        ->join('food_menus','food_menus.id','=','food_order_details.food_menu_id')
        ->where('food_menus.id','=',$menuId)
        ->whereBetween('orders.created_at',[$start,$end])
        ->select('orders.*','orders.created_at')
        ->filter($filter)->orderBy('orders.id','desc')->get();

    }

    public function getDailyReport($request)
    {
        # code...
    }

    public function getDailyExportExcel($request)
    {
        $query = $this->orderModel->where('service_category_id',config('enums.serviceCategory.foodshop'))
                ->join('food_order_details','food_order_details.order_id','=','orders.id')
                ->join('food_menus','food_menus.id','=','food_order_details.food_menu_id')
                ->where('orders.vendor_id','=',6)
                ->select('food_order_details.*','orders.created_at','orders.order_status','orders.order_code','food_menus.name');
                if(!$request->date){
                    $query->whereDate('created_at',Carbon::today());
                }else{
                    $query->whereDate('created_at',$request->date);
                }
        $getAll = $query->orderBy('created_at')->get();

        return Excel::download(new FoodDailyExport($getAll), 'foodShop.xlsx');
        
    }
}