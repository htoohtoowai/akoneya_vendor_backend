<?php
namespace App\Services\Aircon;

use App\Repositories\Aircon\OrderRepository;
use App\Exceptions\NotFoundException;

class OrderService
{
    public function __construct(OrderRepository $orderRepo)
    {
        $this->orderRepo = $orderRepo;
    }

    public function getOrderLists($filter, $request, $serviceCategoryId)
    {
        return $this->orderRepo->getOrderListByServiceIdAndAuthId($filter, $request, $serviceCategoryId);
    }

    public function orderDetail($id)
    {
        $data = $this->orderRepo->getByOrderStatusAndId($id);
        if (!$data) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        return $data;
    }    

    public function orderDetailAccept($id, $request)
    {
        $data = $this->orderRepo->orderDetailAccept($id, $request);
    
        return $data;
    }

}