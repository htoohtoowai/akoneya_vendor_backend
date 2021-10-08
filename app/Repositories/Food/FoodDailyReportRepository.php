<?php

namespace App\Repositories\Food;

use App\Models\Foods\FoodShop;
use App\Models\Foods\FoodShopCategory;
use App\Models\Order;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use DB;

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
                $q->where('order_status', config('enums.orderStatus.done'))->orwhere('order_status', config('enums.orderStatus.completeDelivered'))->orwhere('order_status', config('enums.orderStatus.close'))->orwhere('order_status', config('enums.orderStatus.cancelled'));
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
        $resultData = [];
        $totalQty = 0;
        $query = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
                ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
                ->where('food_menus.id', '=', $menuId)
                ->select('food_order_details.*', 'orders.created_at')
                ->filter($filter);
        if (!$request->date) {
            $query->whereDate('created_at', Carbon::today());
        } else {
            $query->whereDate('created_at', $request->date);
        }
        if ($request->orderListType == config('enums.foodShop.orderListType.all')) {
            $query->where(function ($q) {
                $q->where('order_status', config('enums.orderStatus.done'))->orwhere('order_status', config('enums.orderStatus.completeDelivered'))->orwhere('order_status', config('enums.orderStatus.close'))->orwhere('order_status', config('enums.orderStatus.cancelled'));
            });
        }
        $getAll = $query->orderBy('created_at')->get();
        foreach ($getAll as $key => $data) {
            $getAll[$key]->createdAt = Carbon::parse($data->created_at)->format('Y-m-d H:i');
        }

        $groupByData = $getAll->groupBy('createdAt');
        $indexOne = 0;
        foreach ($groupByData as $data) {
            foreach ($data as $indexTwo => $res) {
                $resultData[$indexOne] = $res;
            }
            $resultData[$indexOne]['totalQty'] = $data->sum('qty');
            $resultData[$indexOne]['totalAmount'] = $data->sum('total_price');
            ++$indexOne;
        }

        return ['resultData' => $resultData, 'getAll' => $getAll];
    }

    public function getDailyOrderListByMenuId($menuId, $request, $date, $filter)
    {
        $start = Carbon::parse($date.' '.$request->time)->format('Y-m-d H:i');
        $end = Carbon::parse($date.' '.$request->time)->addMinute()->format('Y-m-d H:i');

        return $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
        ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
        ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
        ->where('food_menus.id', '=', $menuId)
        ->whereBetween('orders.created_at', [$start, $end])
        ->select('orders.*', 'orders.created_at')
        ->filter($filter)
        ->where(function ($q) {
            $q->where('order_status', config('enums.orderStatus.done'))->orwhere('order_status', config('enums.orderStatus.completeDelivered'))->orwhere('order_status', config('enums.orderStatus.close'))->orwhere('order_status', config('enums.orderStatus.cancelled'));
        })
        ->orderBy('orders.id', 'desc')->get();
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
                                    ->where('service_category_id', config('enums.serviceCategory.foodshop'))
                                    ->whereBetween('created_at', [$date.' '.$shop->available_from, $date.' '.$shop->available_to])
                                    ->select('order_status', 'created_at', DB::raw('DATE_FORMAT(created_at, "%H") as formatted_date'), 'food_order_details.*', DB::raw('SUM(qty) as order_count'), DB::raw('SUM(food_order_details.total_price) as total_amount'))

                                    ->groupBy('formatted_date')->orderBy('formatted_date')->get();
        $rawQuery = $this->orderModel->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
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

        $successQuery = $rawQuery->where(function ($q) {$q->where('order_status', 2)->orWhere('order_status', 10)->orWhere('order_status', 11); });

        $successOrderCount = $successQuery->get()->sum('order_count');
        $successOrderAmount = $successQuery->get()->sum('total_amount');
        $successOrder = [
            'totalQty' => $successOrderCount,
            'totalAmount' => $successOrderAmount,
        ];

        $cancelQuery = $this->orderModel->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
        ->where('service_category_id', config('enums.serviceCategory.foodshop'))
        ->whereBetween('created_at', [$date.' '.$shop->available_from, $date.' '.$shop->available_to])
        ->select('food_menu_id', 'order_status', 'orders.created_at', DB::raw('SUM(qty) as order_count'), DB::raw('SUM(food_order_details.total_price) as total_amount'))
        ->groupBy('food_menu_id')
        ->where('order_status', 4);
        $cancelOrderCount = $cancelQuery->get()->sum('order_count');
        $cancelOrderAmount = $cancelQuery->get()->sum('total_amount');
        $cancelOrder = [
            'totalQty' => $cancelOrderCount,
            'totalAmount' => $cancelOrderCount,
        ];

        return ['allOrder' => $allOrder, 'successOrder' => $successOrder, 'cancelOrder' => $cancelOrder, 'order' => $order];
    }
}
