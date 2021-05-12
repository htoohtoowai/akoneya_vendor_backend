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

    public function houseKeepingorderDetail($id)
    {
        $data = $this->orderRepo->getHouseKeepingOrderStatusAndId($id);
        if (!$data) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        return $data;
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