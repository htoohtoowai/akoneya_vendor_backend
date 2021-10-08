<?php

namespace App\Services\Food;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Repositories\Food\FoodOrderRepository;
use App\Repositories\TransactionRepository;
use App\Repositories\Food\FoodOrderDetailRepository;

class FoodOrderService
{
    public function __construct(FoodOrderRepository $foodOrderRepo, TransactionRepository $transactionRepo, FoodOrderDetailRepository $orderDetailRepo)
    {
        $this->foodOrderRepo = $foodOrderRepo;
        $this->transactionRepo = $transactionRepo;
        $this->orderDetailRepo = $orderDetailRepo;
        $this->foodShopCategoryId = config('enums.serviceCategory.foodshop');
    }

    public function getAllFoodOrder($foodOrderFilter, $request, $nextId)
    {
        $avaService = $this->foodOrderRepo->checkAvailableServiceWithAuthId($this->foodShopCategoryId, $request->auth_user_id);

        if (!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        return $this->foodOrderRepo->getAllFoodOrder($foodOrderFilter, $request, $nextId);
    }

    public function getOrderDeatil($id, $authId)
    {
        $vendorUser = $this->foodOrderRepo->getUserInfo($authId);

        $data = $this->foodOrderRepo->getBypostIdAndAuthId($id, $vendorUser->vendor_id);
        if (!$data) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return $data;
    }

    public function confirmOrder($id, $authId, $request)
    {
        $vendorUser = $this->foodOrderRepo->getUserInfo($authId);
        $order = $this->foodOrderRepo->getOrder($id, $vendorUser->vendor_id);

        if ($order->order_status==config('enums.orderStatus.customerEditing')) {
            throw new NotFoundException(trans('message.customerEditMsg'));
        }

        if ($order->order_status!=config('enums.orderStatus.pending')) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $transaction = $this->transactionRepo->getTransactionData($order->id, config('enums.serviceCategory.foodshop'), $order->vendor_id);
        if ($transaction) {
            throw new BadRequestException(trans('message.orderExist'));
        }

        if ($order->order_type == config('enums.orderType.deliver') && $request->riderType==config('enums.riderType.akoneyaDeliver')) {
            $riderNotFound = $this->foodOrderRepo->getRider($order, $vendorUser->vendor_id);
            if ($riderNotFound==false) {
                return 1;
            } else {
                $order->update([
                    'order_status' => config('enums.orderStatus.inProgress'),
                    'rider_type' => $request->riderType ? $request->riderType: null,
                    'cooking_time' => $request->cookingTime ? $request->cookingTime: null
                ]);
            }
        } else {
            $order->update([
                'order_status' => config('enums.orderStatus.inProgress'),
                'rider_type' => $request->riderType ? $request->riderType: null,
                'cooking_time' => $request->cookingTime ? $request->cookingTime: null
            ]);
        }
        
       
        $this->transactionRepo->createInprogressTransaction($order, $authId);
    }

    public function doneOrder($id, $authId)
    {
        $vendorUser = $this->foodOrderRepo->getUserInfo($authId);

        $order = $this->foodOrderRepo->getFinishCookOrder($id, $vendorUser->vendor_id);

        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        if ($order->order_status!=config('enums.orderStatus.finishCook') && $order->order_status!=config('enums.orderStatus.arrivedAtShop')) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        
        if ($order->order_type == config('enums.orderType.deliver') && $order->rider_type==config('enums.riderType.akoneyaDeliver')) {
            $riderorder = $this->foodOrderRepo->getArrivedRider($id);
            if (!$riderorder) {
                throw new NotFoundException(trans('message.riderNotFound'));
            }

            if ($riderorder->order_status!=config('enums.riderOrderStatus.arrivedAtShop') && $order->rider_type==config('enums.riderType.akoneyaDeliver')) {
                throw new NotFoundException(trans('message.riderNotArriveMsg'));
            }
        }

        $transaction = $this->transactionRepo->getTransactionData($order->id, config('enums.serviceCategory.foodshop'), $order->vendor_id);
        if (!$transaction) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        if ($order->order_type == config('enums.orderType.deliver') && $order->rider_type==config('enums.riderType.akoneyaDeliver')) {
            $order->update([
                'order_status' => config('enums.orderStatus.riderPickup'),
            ]);
            $transaction->update([
                'status' => config('enums.orderStatus.riderPickup'),
            ]);
        } else {
            $order->update([
                'order_status' => config('enums.orderStatus.done'),
            ]);
            $transaction->update([
                'status' => config('enums.orderStatus.done'),
            ]);
        }
    }

    public function finishCookOrder($id, $authId)
    {
        $vendorUser = $this->foodOrderRepo->getUserInfo($authId);

        $order = $this->foodOrderRepo->getInprogressOrderAndArrivedRider($id, $vendorUser->vendor_id);

        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $transaction = $this->transactionRepo->getTransactionData($order->id, config('enums.serviceCategory.foodshop'), $order->vendor_id);

        if (!$transaction) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $order->update([
            'order_status' => config('enums.orderStatus.finishCook'),
        ]);
        $transaction->update([
            'status' => config('enums.orderStatus.finishCook'),
        ]);
    }

    public function getDoneOrderByDate($request)
    {
        $vendor = $this->foodOrderRepo->checkAvailableServiceWithAuthId(config('enums.serviceCategory.foodshop'), $request->auth_user_id);
        
        if (!$vendor) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
        $orderIds = $this->foodOrderRepo->getDoneOrderByDate($request, $vendor);
   
        return $this->orderDetailRepo->getOrderDetailByOrderId($orderIds, $request);
    }
}
