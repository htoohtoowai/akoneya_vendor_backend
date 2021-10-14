<?php

namespace App\Repositories\Food;

use App\Exports\FoodDailyExport;
use App\Models\Foods\FoodShop;
use App\Models\Foods\FoodShopCategory;
use App\Models\Order;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Dompdf\Adapter\CPDF;
use Dompdf\Dompdf;
use Dompdf\Exception;

class FoodDailyReportRepository extends BaseRepository
{
    public function __construct(FoodShopCategory $foodCategoryModel, Order $orderModel, FoodShop $foodShopModel)
    {
        $this->foodCategoryModel = $foodCategoryModel;
        $this->foodShopModel = $foodShopModel;
        $this->orderModel = $orderModel;
        $this->nextId = 0;
        $this->perPage = config('enums.perPage');
    }

    public function getDailyReportMenu($request, $filter)
    {
        $query = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
                ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
                ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
                ->select('food_menus.*', DB::raw('SUM(qty) as order_count'))
                ->groupBy('food_menu_id')
                ->filter($filter);

        if (!$request->date) {
            $query->whereDate('created_at', Carbon::today());
        } else {
            $query->whereDate('created_at', $request->date);
        }
        if ($request->orderListType == config('enums.foodShop.orderListType.all')) {
            $query->where(function ($q) {
                $q->where('order_status', config('enums.orderStatus.done'))
                ->orwhere('order_status', config('enums.orderStatus.completeDelivered'))
                ->orwhere('order_status', config('enums.orderStatus.close'))
                ->orwhere('order_status', config('enums.orderStatus.cancelled'));
            });
        }

        return $query->orderBy('order_count', 'desc')->get();
    }

    public function getFoodCategoryById($id)
    {
        return $this->foodCategoryModel->find($id);
    }

    public function getDailyReportByMenuId($menuId, $request, $filter)
    {
        $query = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
                ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
                ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
                ->where('food_menus.id', '=', $menuId)
                ->select('food_order_details.*', 'orders.created_at', DB::raw('DATE_FORMAT(created_at, "%Y-%m-%d") as formatted_date'))
                ->filter($filter);
        if (!$request->date) {
            $query->whereDate('created_at', Carbon::today());
        } else {
            $query->whereDate('created_at', $request->date);
        }
        if ($request->orderListType == config('enums.foodShop.orderListType.all')) {
            $query->where(function ($q) {
                $q->where('order_status', config('enums.orderStatus.done'))
                ->orwhere('order_status', config('enums.orderStatus.completeDelivered'))
                ->orwhere('order_status', config('enums.orderStatus.close'))
                ->orwhere('order_status', config('enums.orderStatus.cancelled'));
            });
        }

        $getAll = $query->get();
        $groupByData = $query->orderBy('formatted_date')->groupBy('formatted_date')->paginate($this->perPage);

        $resultData = [];
        $indexOne = 0;
        foreach ($groupByData as $data) {
            $resultData[$indexOne] = $data;
            $groupQty = collect($getAll)->groupBy('formatted_date');
            $resultData[$indexOne]['totalQty'] = $groupQty[$data->formatted_date]->sum('qty');
            $resultData[$indexOne]['totalAmount'] = $groupQty[$data->formatted_date]->sum('total_price');
            ++$indexOne;
        }

        return ['resultData' => $resultData, 'getAll' => $getAll, 'dataWithPaginate' => $groupByData];
    }

    public function getDailyOrderListByMenuId($menuId, $request, $date, $filter)
    {
        $start = Carbon::parse($date.' '.$request->time)->format('Y-m-d H:i');
        $end = Carbon::parse($date.' '.$request->time)->addMinute()->format('Y-m-d H:i');

        return $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
        ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
        ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
        ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
        ->where('food_menus.id', '=', $menuId)
        ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
        ->whereBetween('orders.created_at', [$start, $end])
        ->select('orders.*', 'orders.created_at')
        ->filter($filter)
        ->where(function ($q) {
            $q->where('order_status', config('enums.orderStatus.done'))->orwhere('order_status', config('enums.orderStatus.completeDelivered'))->orwhere('order_status', config('enums.orderStatus.close'))->orwhere('order_status', config('enums.orderStatus.cancelled'));
        })
        ->orderBy('orders.id', 'desc')->paginate($this->perPage);
    }

    public function getDailyReport($request, $date, $filter)
    {
        $userInfo = $this->getUserInfo($request->auth_user_id);

        $shop = $this->foodShopModel->where('vendor_id', $userInfo->vendor_id)->select('available_from', 'available_to')->first();

        $order = $this->orderModel->filter($filter)
                                    ->where(function ($q) {
                                        $q->where('order_status', config('enums.orderStatus.done'))->orwhere('order_status', config('enums.orderStatus.completeDelivered'))->orwhere('order_status', config('enums.orderStatus.close'))->orwhere('order_status', config('enums.orderStatus.cancelled'));
                                    })
                                    ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                                    ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
                                    ->where('service_category_id', config('enums.serviceCategory.foodshop'))
                                    ->whereBetween('created_at', [$date.' '.$shop->available_from, $date.' '.$shop->available_to])
                                    ->select('order_status', 'created_at', DB::raw('DATE_FORMAT(created_at, "%H") as formatted_date'), 'food_order_details.*', DB::raw('SUM(qty) as order_count'), DB::raw('SUM(food_order_details.total_price) as total_amount'))
                                    ->groupBy('formatted_date')->orderBy('formatted_date')->get();

        $rawQuery = $this->orderModel->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                                ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
                                ->where('service_category_id', config('enums.serviceCategory.foodshop'))
                                ->whereBetween('created_at', [$date.' '.$shop->available_from, $date.' '.$shop->available_to])
                                ->select('food_menu_id', 'order_status', 'orders.created_at', DB::raw('SUM(qty) as order_count'), DB::raw('SUM(food_order_details.total_price) as total_amount'))
                                ->groupBy('food_menu_id');

        $allQuery = $rawQuery->where(function ($q) {$q->where('order_status', config('enums.orderStatus.done'))->orWhere('order_status', config('enums.orderStatus.completeDelivered'))->orWhere('order_status', config('enums.orderStatus.close'))->orWhere('order_status', config('enums.orderStatus.cancelled')); })->get();

        $allOrderCount = $allQuery->sum('order_count');
        $allOrderAmount = $allQuery->sum('total_amount');

        $allOrder = [
            'totalQty' => $allOrderCount,
            'totalAmount' => $allOrderAmount,
        ];

        $successQuery = $rawQuery->where(function ($q) {$q->where('order_status', config('enums.orderStatus.done'))->orWhere('order_status', config('enums.orderStatus.completeDelivered'))->orWhere('order_status', config('enums.orderStatus.close')); });

        $successOrderCount = $successQuery->get()->sum('order_count');
        $successOrderAmount = $successQuery->get()->sum('total_amount');
        $successOrder = [
            'totalQty' => $successOrderCount,
            'totalAmount' => $successOrderAmount,
        ];

        $cancelOrder = [
            'totalQty' => $allOrder['totalQty'] - $successOrder['totalQty'],
            'totalAmount' => $allOrder['totalAmount'] - $successOrder['totalAmount'],
        ];

        return ['allOrder' => $allOrder, 'successOrder' => $successOrder, 'cancelOrder' => $cancelOrder, 'order' => $order];
    }

    public function getDailyExportExcel($request)
    {
        $userInfo = $this->getUserInfo($request->auth_user_id);
        $query = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
                ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
                ->where('orders.vendor_id', $userInfo->vendor_id)
                ->where(function ($q) {
                    $q->where('order_status', config('enums.orderStatus.done'))->orwhere('order_status', config('enums.orderStatus.completeDelivered'))->orwhere('order_status', config('enums.orderStatus.close'))->orwhere('order_status', config('enums.orderStatus.cancelled'));
                })
                ->select('food_order_details.*', 'orders.created_at', 'orders.order_status', 'orders.order_code', 'food_menus.name');
        if (!$request->date) {
            $query->whereDate('created_at', Carbon::today());
        } else {
            $query->whereDate('created_at', $request->date);
        }
        $getAll = $query->orderBy('created_at')->get();

        $rawQuery = $this->orderModel->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
                                ->where('service_category_id', config('enums.serviceCategory.foodshop'))
                                ->where('orders.vendor_id', $userInfo->vendor_id)
                                ->where(function ($q) {
                                    $q->where('order_status', 2)->orWhere('order_status', 10)->orWhere('order_status', 11)->orWhere('order_status', 4);
                                })
                                ->select('food_menu_id', 'orders.order_status', 'orders.created_at', DB::raw('SUM(qty) as order_count'), DB::raw('SUM(food_order_details.total_price) as total_amount'));
        if (!$request->date) {
            $rawQuery->whereDate('created_at', Carbon::today());
        } else {
            $rawQuery->whereDate('created_at', $request->date);
        }

        $rawQuery->groupBy('food_menu_id')->get();

        $allOrderCount = $rawQuery->get()->sum('order_count');
        $allOrderAmount = $rawQuery->get()->sum('total_amount');

        $allOrder = [
            'totalQty' => $allOrderCount,
            'totalAmount' => $allOrderAmount,
        ];

        $successQuery = $rawQuery->where(function ($q) {$q->where('order_status', 2)->orWhere('order_status', 10)->orWhere('order_status', 11); });

        $successOrderCount = $successQuery->get()->sum('order_count');
        $successOrderAmount = $successQuery->get()->sum('total_amount');
        $successOrder = [
            'totalQty' => $successOrderCount,
            'totalAmount' => $successOrderAmount,
        ];

        $cancelQuery = $this->orderModel->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
        ->where('service_category_id', config('enums.serviceCategory.foodshop'))
        ->select('food_menu_id', 'orders.order_status', 'orders.created_at', DB::raw('SUM(qty) as order_count'), DB::raw('SUM(food_order_details.total_price) as total_amount'))
        ->groupBy('food_menu_id')
        ->where('order_status', 4)
        ->where('orders.vendor_id', $userInfo->vendor_id);
        if (!$request->date) {
            $cancelQuery->whereDate('created_at', Carbon::today());
        } else {
            $cancelQuery->whereDate('created_at', $request->date);
        }
        $cancelOrderCount = $cancelQuery->get()->sum('order_count');
        $cancelOrderAmount = $cancelQuery->get()->sum('total_amount');
        $cancelOrder = [
            'totalQty' => $cancelOrderCount,
            'totalAmount' => $cancelOrderCount,
        ];
        //====================================

        $totalMenus = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
                ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
                ->select('food_menus.*', DB::raw('SUM(qty) as order_count '), DB::raw('SUM(food_order_details.total_price) as total_amount '));
        if (!$request->date) {
            $totalMenus->whereDate('created_at', Carbon::today());
        } else {
            $totalMenus->whereDate('created_at', $request->date);
        }
        $totalMenus->where(function ($q) {
            $q->where('order_status', 2)->orWhere('order_status', 10)->orWhere('order_status', 11)->orWhere('order_status', 4);
        });

        $totalMenus->groupBy('food_menu_id');
        $totalOrderMenus = $totalMenus->orderBy('order_count', 'desc')->get()->toArray();

        $cancelMenus = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
                ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
                ->select('food_menus.*', DB::raw('SUM(qty) as cancel_order_count '))
                ->where('order_status', 4)
                ->groupBy('food_menu_id');
        if (!$request->date) {
            $cancelMenus->whereDate('created_at', Carbon::today());
        } else {
            $cancelMenus->whereDate('created_at', $request->date);
        }

        $cancelOrderMenus = $cancelMenus->orderBy('cancel_order_count', 'desc')->get()->toArray();

        $totalOrderMenusCollection = collect($totalOrderMenus);
        $cancelOrderMenusCollection = collect($cancelOrderMenus);
        $totalMenuReport = $totalOrderMenusCollection->merge($cancelOrderMenusCollection)
                            ->groupBy('id')
                            ->map(function ($items) {
                                return Arr::collapse($items);
                            });
                                    
        if (!$request->date) {
            $exportDate = Carbon::today();
        } else {
            $exportDate = $request->date;
        }

        if($request->reportType==1){
            $reportFileName ='foods/excel/'.time().Str::random(6).'foodShop.xlsx';
            Excel::store(new FoodDailyExport($getAll, $allOrder, $successOrder, $cancelOrder, $totalMenuReport, $exportDate), $reportFileName,'akoneya-excel');
        }else{
            $reportFileName ='foods/excel/'.time().Str::random(6).'foodShop.pdf';
            Excel::store(new FoodDailyExport($getAll, $allOrder, $successOrder, $cancelOrder, $totalMenuReport, $exportDate), $reportFileName, 'akoneya-excel', \Maatwebsite\Excel\Excel::MPDF);
        }

        $fileUrl = [ 'fileUrl' => url('/').'/api/download-report/?excelName='.$reportFileName,'fileName' => $reportFileName];  

        return $fileUrl;
    
    }

    public function deleteExportExcel($request)
    {
        if ($request->name) {
            return Storage::delete($request->name);
            
        }
    }

    public function getAllMenuByCategoryId($categoryId, $request, $filter)
    {
        $query = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
        ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
        ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
        ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
        ->where('food_menus.food_shop_category_id', $categoryId)
        ->select('food_menus.*', DB::raw('SUM(qty) as order_count'))
        ->groupBy('food_menu_id')
        ->filter($filter);
        if (!$request->date) {
            $query->whereDate('created_at', Carbon::today());
        } else {
            $query->whereDate('created_at', $request->date);
        }
        if ($request->orderListType == config('enums.foodShop.orderListType.all')) {
            $query->where(function ($q) {
                $q->where('order_status', config('enums.orderStatus.done'))
                ->orwhere('order_status', config('enums.orderStatus.completeDelivered'))
                ->orwhere('order_status', config('enums.orderStatus.close'))
                ->orwhere('order_status', config('enums.orderStatus.cancelled'));
            });
        }

        $getAll = $query->orderBy('order_count', 'desc')->paginate($this->perPage);

        return $getAll;
    }
    
    public function downloadExportExcel($request)
    {
        if($request->excelName){
            ob_end_clean();
            return Storage::download($request->excelName);
        }
    }
}
