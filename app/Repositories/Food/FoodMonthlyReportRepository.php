<?php

namespace App\Repositories\Food;

use App\Exports\FoodOrderExport;
use App\Exports\FoodShopExport;
use App\Models\Foods\FoodMenu;
use App\Models\Foods\FoodShopCategory;
use App\Models\Order;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use DB;
use Maatwebsite\Excel\Facades\Excel;

class FoodMonthlyReportRepository extends BaseRepository
{
    public function __construct(FoodShopCategory $foodCategoryModel, Order $orderModel, FoodMenu $foodMenu)
    {
        $this->foodCategoryModel = $foodCategoryModel;
        $this->orderModel = $orderModel;
        $this->foodMenuModel = $foodMenu;
        $this->nextId = 0;
        $this->perPage = config('enums.perPage');
    }

    public function getMonthlyReportMenu($request, $filter)
    {
        if (!$request->date) {
            $date = Carbon::now();
        } else {
            $date = Carbon::createFromFormat('Y-m', $request->date);
        }

        $startOfMonth = $date->startOfMonth()->format('Y-m-d');
        $endOfMonth = $date->endOfMonth()->format('Y-m-d');

        $query = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
                ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
                ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->select('food_menus.*', DB::raw('SUM(qty) as order_count'))
                ->groupBy('food_menu_id')
                ->filter($filter);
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

    public function getMonthlyReportByMenuId($menuId, $request, $filter)
    {
        if (!$request->date) {
            $date = Carbon::now();
        } else {
            $date = Carbon::createFromFormat('Y-m', $request->date);
        }

        $startOfMonth = $date->startOfMonth()->format('Y-m-d');
        $endOfMonth = $date->endOfMonth()->format('Y-m-d');

        $query = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
                ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
                ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
                ->where('food_menus.id', '=', $menuId)
                ->select('food_order_details.*', 'orders.created_at', DB::raw('DATE_FORMAT(created_at, "%Y-%m-%d") as formatted_date'))
                ->filter($filter);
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

    public function getMonthlyOrderListByMenuId($menuId, $request, $date, $filter)
    {
        $orderDay = Carbon::parse($date.'-'.$request->orderDay)->format('Y-m-d');

        return $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
        ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
        ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
        ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
        ->where('food_menus.id', '=', $menuId)
        ->whereDate('orders.created_at', $orderDay)
        ->select('orders.*', 'orders.created_at')
        ->filter($filter)
        ->where(function ($q) {
            $q->where('order_status', config('enums.orderStatus.done'))->orwhere('order_status', config('enums.orderStatus.completeDelivered'))->orwhere('order_status', config('enums.orderStatus.close'))->orwhere('order_status', config('enums.orderStatus.cancelled'));
        })
        ->orderBy('orders.id', 'desc')->paginate($this->perPage);
    }

    public function getMonthlyReport($request, $filter)
    {
        if (!$request->date) {
            $date = Carbon::now();
        } else {
            $date = Carbon::createFromFormat('Y-m', $request->date);
        }

        $startOfMonth = $date->startOfMonth()->format('Y-m-d');
        $endOfMonth = $date->endOfMonth()->format('Y-m-d');

        $order = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
                                ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                                ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
                                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                                ->select('order_status', 'created_at', 'food_order_details.*', DB::raw('DATE_FORMAT(created_at, "%Y-%m-%d") as formatted_date'), DB::raw('SUM(qty) as order_count'), DB::raw('SUM(food_order_details.total_price) as total_amount'))
                                ->filter($filter)
                                ->where(function ($q) {
                                    $q->where('order_status', config('enums.orderStatus.done'))->orwhere('order_status', config('enums.orderStatus.completeDelivered'))->orwhere('order_status', config('enums.orderStatus.close'))->orwhere('order_status', config('enums.orderStatus.cancelled'));
                                })
                                ->groupBy('formatted_date')->orderBy('formatted_date')->get();

        $rawQuery = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
                            ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                            ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
                            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                            ->select('order_status', DB::raw('SUM(qty) as order_count'));

        $startOfPreviousMonth = Carbon::createFromFormat('Y-m-d', $startOfMonth)->subMonths(1)->format('Y-m-d');
        $endOfPreviousMonth = Carbon::createFromFormat('Y-m-d', $endOfMonth)->subMonths(1)->format('Y-m-d');

        $previousMonthQuery = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
                        ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                        ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
                        ->whereBetween('created_at', [$startOfPreviousMonth, $endOfPreviousMonth]);

        $previousOrderCount = $previousMonthQuery->count();

        if (empty($order->toArray()) && $previousOrderCount == 0) {
            $allOrder = [
                'prveiousMonthQty' => 0,
                'nowMonthQty' => 0,
                'percent' => 0,
                ];
            $successOrder = [
                    'prveiousMonthQty' => 0,
                    'nowMonthQty' => 0,
                    'percent' => 0,
                    ];
            $cancelOrder = [
                        'prveiousMonthQty' => 0,
                        'nowMonthQty' => 0,
                        'percent' => 0,
                        ];
        } else {
            if ($previousOrderCount == 0) {
                $allQuery = $rawQuery->where(function ($q) {$q->where('order_status', config('enums.orderStatus.done'))->orWhere('order_status', config('enums.orderStatus.completeDelivered'))->orWhere('order_status', config('enums.orderStatus.close'))->orWhere('order_status', config('enums.orderStatus.cancelled')); })->get();

                $allOrder = [
                'prveiousMonthQty' => 0,
                'nowMonthQty' => $allQuery->sum('order_count'),
                'percent' => 100,
                ];

                $successQuery = $rawQuery->where(function ($q) {$q->where('order_status', config('enums.orderStatus.done'))->orWhere('order_status', config('enums.orderStatus.completeDelivered'))->orWhere('order_status', config('enums.orderStatus.close')); })->get();
                $successOrder = [
                'prveiousMonthQty' => 0,
                'nowMonthQty' => $successQuery->sum('order_count'),
                'percent' => 100,
                ];
                $cancelOrder = [
                'prveiousMonthQty' => 0,
                'nowMonthQty' => $allOrder['nowMonthQty'] - $successOrder['nowMonthQty'],
                'percent' => 100,
                ];
            } else {
                $previousAllOrder = $previousMonthQuery->where(function ($q) {$q->where('order_status', config('enums.orderStatus.done'))->orWhere('order_status', config('enums.orderStatus.completeDelivered'))->orWhere('order_status', config('enums.orderStatus.close'))->orWhere('order_status', config('enums.orderStatus.cancelled')); })->select('order_status', DB::raw('SUM(qty) as order_count'))->get();

                $nowMonthAllCount = $rawQuery->get()->sum('order_count');
                $previousAllCount = $previousAllOrder->sum('order_count');
                $allPercent = 0;
                if ($nowMonthAllCount > $previousAllCount) {
                    $allPercent = ($nowMonthAllCount - $previousAllCount) / $nowMonthAllCount * 100;
                } else {
                    if ($previousAllCount == 0) {
                        $allPercent = 0;
                    } else {
                        $allPercent = ($previousAllCount - $nowMonthAllCount) / $previousAllCount * 100;
                    }
                }

                $allOrder = [
                'prveiousMonthQty' => $previousAllCount,
                'nowMonthQty' => $nowMonthAllCount,

                'percent' => round($allPercent, 1),
                ];

                $previousSuccessOrder = $previousMonthQuery->where(function ($q) {$q->where('order_status', config('enums.orderStatus.done'))->orWhere('order_status', config('enums.orderStatus.completeDelivered'))->orWhere('order_status', config('enums.orderStatus.close')); })->select('order_status', DB::raw('SUM(qty) as order_count'))->get();

                $nowMonthSuccessOrder = $rawQuery->where(function ($q) {$q->where('order_status', config('enums.orderStatus.done'))->orWhere('order_status', config('enums.orderStatus.completeDelivered'))->orWhere('order_status', config('enums.orderStatus.close')); })->get();

                $nowMonthSuccessCount = $nowMonthSuccessOrder->sum('order_count');
                $previousSuccessCount = $previousSuccessOrder->sum('order_count');

                $successPercent = 0;
                if ($nowMonthSuccessCount > $previousSuccessCount) {
                    $successPercent = ($nowMonthSuccessCount - $previousSuccessCount) / $nowMonthSuccessCount * 100;
                } else {
                    if ($previousSuccessCount == 0) {
                        $successPercent = 0;
                    } else {
                        $successPercent = ($previousSuccessCount - $nowMonthSuccessCount) / $previousSuccessCount * 100;
                    }
                }

                $successOrder = [
                'prveiousMonthQty' => $previousSuccessCount,
                'nowMonthQty' => $nowMonthSuccessCount,
                'percent' => round($successPercent, 1),
                ];

                $cancelPercent = 0;
                $previousCancelOrderCount = $allOrder['prveiousMonthQty'] - $successOrder['prveiousMonthQty'];
                $nowMonthCancelOrderCount = $allOrder['nowMonthQty'] - $successOrder['nowMonthQty'];
                if ($nowMonthCancelOrderCount > $previousCancelOrderCount) {
                    $cancelPercent = ($nowMonthCancelOrderCount - $previousCancelOrderCount) / $nowMonthCancelOrderCount * 100;
                } else {
                    if ($previousCancelOrderCount == 0) {
                        $cancelPercent = 0;
                    } else {
                        $cancelPercent = ($previousCancelOrderCount - $nowMonthCancelOrderCount) / $previousCancelOrderCount * 100;
                    }
                }

                $cancelOrder = [
                'prveiousMonthQty' => $previousCancelOrderCount,
                'nowMonthQty' => $nowMonthCancelOrderCount,
                'percent' => round($cancelPercent, 1),
                ];
            }
        }

        return ['allOrder' => $allOrder, 'successOrder' => $successOrder, 'cancelOrder' => $cancelOrder, 'order' => $order];
    }

    public function export()
    {
        return Excel::download(new FoodOrderExport(), 'foodShop.xlsx');
        // return Excel::store(new FoodShopExport, 'foodShops.xlsx', 's3');
        // return (new FoodOrderExport(2018))->download('invoices.xlsx');
    }

    public function getAllMenuByCategoryId($categoryId, $request, $filter)
    {
        if (!$request->date) {
            $date = Carbon::now();
        } else {
            $date = Carbon::createFromFormat('Y-m', $request->date);
        }

        $startOfMonth = $date->startOfMonth()->format('Y-m-d');
        $endOfMonth = $date->endOfMonth()->format('Y-m-d');

        $query = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
                ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
                ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
                ->where('food_menus.food_shop_category_id', $categoryId)
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->select('food_menus.*', DB::raw('SUM(qty) as order_count'))
                ->groupBy('food_menu_id')
                ->filter($filter);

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
}
