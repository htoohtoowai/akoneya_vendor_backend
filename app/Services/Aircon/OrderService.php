<?php
namespace App\Services\Aircon;

use App\Repositories\Aircon\OrderRepository;
use App\Exceptions\NotFoundException;

class OrderService
{
    public function __construct(OrderRepository $areaRepo)
    {
        $this->areaRepo = $areaRepo;
    }

    public function getOrderLists($filter, $request, $serviceCategoryId)
    {
        return $this->areaRepo->getOrderListByServiceIdAndAuthId($filter, $request, $serviceCategoryId);
    }

    public function orderDetail($id)
    {
        $data = $this->areaRepo->getByOrderStatusAndId($id);
        if (!$data) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        return $data;
    }    

    public function orderDetailAccept($id, $request)
    {
        $data = $this->areaRepo->orderDetailAccept($id, $request);
    
        return $data;
    }

}