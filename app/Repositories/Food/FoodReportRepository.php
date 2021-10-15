<?php

namespace App\Repositories\Food;

use App\Models\Foods\FoodShopCategory;
use App\Models\Order;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Arr;
use App\Exports\FoodDateRangeExport;
class FoodReportRepository extends BaseRepository
{
    public function __construct(Order $orderModel, FoodShopCategory $foodCategoryModel)
    {
        $this->orderModel = $orderModel;
        $this->foodCategoryModel = $foodCategoryModel;
        $this->perPage = config('enums.perPage');
    }

    public function getReportByDateRange($request, $startDate, $endDate, $filter)
    {
        $order = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
        ->where('vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
        ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
        ->whereBetween('created_at', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
        ->select('order_status', 'created_at', 'food_order_details.*', DB::raw('DATE_FORMAT(created_at, "%Y-%m-%d") as formatted_date'), DB::raw('SUM(qty) as order_count'), DB::raw('SUM(food_order_details.total_price) as total_amount'))
        ->filter($filter)
        ->where(function ($q) {
            $q->where('order_status', config('enums.orderStatus.done'))->orwhere('order_status', config('enums.orderStatus.completeDelivered'))->orwhere('order_status', config('enums.orderStatus.close'))->orwhere('order_status', config('enums.orderStatus.cancelled'));
        })
        ->groupBy('formatted_date')
        ->orderBy('formatted_date')
        ->get();

        $rawQuery = $this->orderModel->where('vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
                                ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                                ->where('service_category_id', config('enums.serviceCategory.foodshop'))
                                ->whereBetween('created_at', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                                ->select('food_menu_id', 'order_status', 'orders.created_at', DB::raw('SUM(qty) as order_count'))
                                ->groupBy('food_menu_id');

        $diffInDays = $startDate->diffInDays($endDate);

        $previousDate = $startDate->subDays($diffInDays);

        $requestStartDate = Carbon::createFromFormat('Y-m-d', $request->startDate)->format('Y-m-d');

        $previousDateQuery = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
                        ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
                        ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                        ->whereBetween('created_at', [$previousDate->format('Y-m-d'), $requestStartDate]);
        $previousOrderCount = $previousDateQuery->count();

        if (empty($order->toArray()) && $previousOrderCount == 0) {
            $allOrder = [
                'prveiousQty' => 0,
                'nowQty' => 0,
                'percent' => 0,
                ];
            $successOrder = [
                'prveiousQty' => 0,
                'nowQty' => 0,
                'percent' => 0,
                ];
            $cancelOrder = [
                'prveiousQty' => 0,
                'nowQty' => 0,
                'percent' => 0,
            ];
        } else {
            if ($previousOrderCount == 0) {
                $allOrderCount = $rawQuery->where(function ($q) {$q->where('order_status', config('enums.orderStatus.done'))->orWhere('order_status', config('enums.orderStatus.completeDelivered'))->orWhere('order_status', config('enums.orderStatus.close'))->orWhere('order_status', config('enums.orderStatus.cancelled')); })->get()->sum('order_count');

                $allOrder = [
                    'prveiousQty' => 0,
                    'nowQty' => $allOrderCount,
                    'percent' => 100,
                ];

                $successOrderCount = $rawQuery->where(function ($q) {$q->where('order_status', config('enums.orderStatus.done'))->orWhere('order_status', config('enums.orderStatus.completeDelivered'))->orWhere('order_status', config('enums.orderStatus.close')); })->get()->sum('order_count');

                $successOrder = [
                    'prveiousQty' => 0,
                    'nowQty' => $successOrderCount,
                    'percent' => 100,
                ];
                $cancelOrder = [
                    'prveiousQty' => 0,
                    'nowQty' => $allOrder['nowQty'] - $successOrder['nowQty'],
                    'percent' => 100,
                ];
            } else {
                $previousAllOrderCount = $previousDateQuery->where(function ($q) {$q->where('order_status', config('enums.orderStatus.done'))->orWhere('order_status', config('enums.orderStatus.completeDelivered'))->orWhere('order_status', config('enums.orderStatus.close'))->orWhere('order_status', config('enums.orderStatus.cancelled')); })->select('order_status', DB::raw('SUM(qty) as order_count'))->get()->sum('order_count');

                $nowAllOrderCount = $rawQuery->where(function ($q) {$q->where('order_status', config('enums.orderStatus.done'))->orWhere('order_status', config('enums.orderStatus.completeDelivered'))->orWhere('order_status', config('enums.orderStatus.close'))->orWhere('order_status', config('enums.orderStatus.cancelled')); })->select('order_status', DB::raw('SUM(qty) as order_count'))->get()->sum('order_count');

                $allPercent = 0;
                if ($nowAllOrderCount > $previousAllOrderCount) {
                    $allPercent = ($nowAllOrderCount - $previousAllOrderCount) / $nowAllOrderCount * 100;
                } else {
                    if ($previousAllOrderCount == 0) {
                        $allPercent = 0;
                    } else {
                        $allPercent = ($previousAllOrderCount - $nowAllOrderCount) / $previousAllOrderCount * 100;
                    }
                }

                $allOrder = [
                    'prveiousQty' => $previousAllOrderCount,
                    'nowQty' => $nowAllOrderCount,

                    'percent' => round($allPercent, 1),
                    ];

                $previousSuccessOrderCount = $previousDateQuery->where(function ($q) {$q->where('order_status', config('enums.orderStatus.done'))->orWhere('order_status', config('enums.orderStatus.completeDelivered'))->orWhere('order_status', config('enums.orderStatus.close')); })->select('order_status', DB::raw('SUM(qty) as order_count'))->get()->sum('order_count');

                $nowSuccessOrderCount = $rawQuery->where(function ($q) {$q->where('order_status', config('enums.orderStatus.done'))->orWhere('order_status', config('enums.orderStatus.completeDelivered'))->orWhere('order_status', config('enums.orderStatus.close')); })->get()->sum('order_count');

                $successPercent = 0;
                if ($nowSuccessOrderCount > $previousSuccessOrderCount) {
                    $successPercent = ($nowSuccessOrderCount - $previousSuccessOrderCount) / $nowSuccessOrderCount * 100;
                } else {
                    if ($previousSuccessOrderCount == 0) {
                        $successPercent = 0;
                    } else {
                        $successPercent = ($previousSuccessOrderCount - $nowSuccessOrderCount) / $previousSuccessOrderCount * 100;
                    }
                }

                $successOrder = [
                    'prveiousQty' => $previousSuccessOrderCount,
                    'nowQty' => $nowSuccessOrderCount,
                    'percent' => round($successPercent, 1),
                ];

                $cancelPercent = 0;
                $previousCancelOrderCount = $allOrder['prveiousQty'] - $successOrder['prveiousQty'];
                $nowCancelOrderCount = $allOrder['nowQty'] - $successOrder['nowQty'];
                if ($nowCancelOrderCount > $previousCancelOrderCount) {
                    $cancelPercent = ($nowCancelOrderCount - $previousCancelOrderCount) / $nowCancelOrderCount * 100;
                } else {
                    if ($previousCancelOrderCount == 0) {
                        $cancelPercent = 0;
                    } else {
                        $cancelPercent = ($previousCancelOrderCount - $nowCancelOrderCount) / $previousCancelOrderCount * 100;
                    }
                }

                $cancelOrder = [
                'prveiousQty' => $previousCancelOrderCount,
                'nowQty' => $nowCancelOrderCount,
                'percent' => round($cancelPercent, 1),
                ];
            }
        }

        return ['allOrder' => $allOrder, 'successOrder' => $successOrder, 'cancelOrder' => $cancelOrder, 'order' => $order];
    }

    public function getReportMenu($request, $filter)
    {
        $query = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
                ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
                ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
                ->whereBetween('created_at', [$request->startDate, $request->endDate])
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

    public function getReportByMenuId($menuId, $request, $filter)
    {
        $query = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
                ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
                ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
                ->where('food_menus.id', '=', $menuId)
                ->whereBetween('created_at', [$request->startDate, $request->endDate])
                ->select('food_order_details.*', 'orders.created_at', DB::raw('DATE_FORMAT(created_at, "%Y-%m-%d") as formatted_date'))
                ->filter($filter);

        if ($request->orderListType == config('enums.foodShop.orderListType.all')) {
            $query->where(function ($q) {
                $q->where('order_status', config('enums.orderStatus.done'))->orwhere('order_status', config('enums.orderStatus.completeDelivered'))->orwhere('order_status', config('enums.orderStatus.close'))->orwhere('order_status', config('enums.orderStatus.cancelled'));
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

    public function getOrderListByMenuId($menuId, $request, $filter)
    {
        return $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
        ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
        ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
        ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
        ->where('food_menus.id', '=', $menuId)
        ->whereDate('orders.created_at', $request->orderDate)
        ->select('orders.*', 'orders.created_at')
        ->filter($filter)
        ->where(function ($q) {
            $q->where('order_status', config('enums.orderStatus.done'))->orwhere('order_status', config('enums.orderStatus.completeDelivered'))->orwhere('order_status', config('enums.orderStatus.close'))->orwhere('order_status', config('enums.orderStatus.cancelled'));
        })
        ->orderBy('orders.id', 'desc')->paginate($this->perPage);
    }

    public function getAllMenuByCategoryId($categoryId, $request, $filter)
    {
        $query = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
        ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
        ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
        ->where('orders.vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
        ->whereBetween('created_at', [$request->startDate, $request->endDate])
        ->select('food_menus.*', DB::raw('SUM(qty) as order_count'))
        ->groupBy('food_menu_id')
        ->filter($filter);
        if ($request->orderListType == config('enums.foodShop.orderListType.all')) {
            $query->where(function ($q) {
                $q->where('order_status', config('enums.orderStatus.done'))
                ->orwhere('order_status', config('enums.orderStatus.completeDelivered'))
                ->orwhere('order_status', config('enums.orderStatus.close'))->orwhere('order_status', config('enums.orderStatus.cancelled'));
            });
        }

        return $query->orderBy('order_count', 'desc')->paginate($this->perPage);
    }

    public function getDateRangeExportExcel($request)
    {
        $userInfo = $this->getUserInfo($request->auth_user_id);
        $query = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
                ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
                ->where('orders.vendor_id', $userInfo->vendor_id)
                ->where(function ($q) {
                    $q->where('order_status', config('enums.orderStatus.done'))->orwhere('order_status', config('enums.orderStatus.completeDelivered'))->orwhere('order_status', config('enums.orderStatus.close'))->orwhere('order_status', config('enums.orderStatus.cancelled'));
                })
                ->whereBetween('created_at', [$request->startDate, $request->endDate])
                ->select('food_order_details.*', 'orders.created_at', 'orders.order_status', 'orders.order_code', 'food_menus.name');
        $getAll = $query->orderBy('created_at')->get();

        $rawQuery = $this->orderModel->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
                    ->where('service_category_id', config('enums.serviceCategory.foodshop'))
                    ->where('orders.vendor_id', $userInfo->vendor_id)
                    ->where(function ($q) {
                        $q->where('order_status', 2)->orWhere('order_status', 10)->orWhere('order_status', 11)->orWhere('order_status', 4);
                    })
                    ->whereBetween('created_at', [$request->startDate, $request->endDate])
                    ->select('food_menu_id', 'orders.order_status', 'orders.created_at', DB::raw('SUM(qty) as order_count'), DB::raw('SUM(food_order_details.total_price) as total_amount'));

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
        ->whereBetween('created_at', [$request->startDate, $request->endDate])
        ->where('orders.vendor_id', $userInfo->vendor_id);
        $cancelOrderCount = $cancelQuery->get()->sum('order_count');
        $cancelOrderAmount = $cancelQuery->get()->sum('total_amount');
        $cancelOrder = [
            'totalQty' => $cancelOrderCount,
            'totalAmount' => $cancelOrderAmount,
        ];
        //====================================

        $totalMenus = $this->orderModel->where('service_category_id', config('enums.serviceCategory.foodshop'))
                ->join('food_order_details', 'food_order_details.order_id', '=', 'orders.id')
                ->join('food_menus', 'food_menus.id', '=', 'food_order_details.food_menu_id')
                ->whereBetween('created_at', [$request->startDate, $request->endDate])
                ->select('food_menus.*', DB::raw('SUM(qty) as order_count '), DB::raw('SUM(food_order_details.total_price) as total_amount '));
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
                ->whereBetween('created_at', [$request->startDate, $request->endDate])
                ->groupBy('food_menu_id');

        $cancelOrderMenus = $cancelMenus->orderBy('cancel_order_count', 'desc')->get()->toArray();

        $totalOrderMenusCollection = collect($totalOrderMenus);
        $cancelOrderMenusCollection = collect($cancelOrderMenus);
        $totalMenuReport = $totalOrderMenusCollection->merge($cancelOrderMenusCollection)
                            ->groupBy('id')
                            ->map(function ($items) {
                                return Arr::collapse($items);
                            });


        $exportDate = $request->startDate.'-'.$request->endDate;
                                    
        if($request->reportType==1){
            $reportFileName ='foods/excel/'.time().Str::random(6).'foodShop.xlsx';
            Excel::store(new FoodDateRangeExport($getAll, $allOrder, $successOrder, $cancelOrder, $totalMenuReport,$exportDate), $reportFileName,'akoneya-excel');
        }else{
            $reportFileName ='foods/excel/'.time().Str::random(6).'foodShop.pdf';
            Excel::store(new FoodDateRangeExport($getAll, $allOrder, $successOrder, $cancelOrder, $totalMenuReport,$exportDate), $reportFileName, 'akoneya-excel', \Maatwebsite\Excel\Excel::MPDF);
        }

        $fileUrl = [ 'fileUrl' => url('/').'/api/download-report/?excelName='.$reportFileName,'fileName' => $reportFileName];  

        return $fileUrl;
    
    }
}
