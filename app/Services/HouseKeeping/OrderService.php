<?php
namespace App\Services\HouseKeeping;

use App\Repositories\HouseKeeping\OrderRepository;
use App\Exceptions\NotFoundException;
use App\Models\Customer;

class OrderService
{
    public function __construct(OrderRepository $orderRepo)
    {
        $this->orderRepo = $orderRepo;
    }

    public function houseKeepingorderDetail($orderId, $authUserId)
    {
        $data = $this->orderRepo->orderInfoById($orderId, $authUserId);
       
        if (!$data) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $order = $this->orderRepo->getHouseKeepingOrderStatusAndId($orderId, $authUserId);
        return $order;
    }

    public function doneOrder($serviceCategoryId, $orderId, $request)
    {
        return $this->orderRepo->doneOrder($serviceCategoryId, $orderId, $request);
    }

    public function getHouseKeepingOrderList($filter, $request)
    {
        return $this->orderRepo->getHouseKeepingOrderListByServiceIdAndAuthId($filter, $request);
    }

}
