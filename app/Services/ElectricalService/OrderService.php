<?php 

namespace App\Services\ElectricalService;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Repositories\ElectricalService\OrderRepository;

class OrderService 
{
    public function __construct(OrderRepository $orderRepo)
    {
        $this->orderRepo = $orderRepo;
    }
    
    public function getOrderDetails($id, $authUserId)
    {
        $order = $this->orderRepo->getPendingOrderById($id);
        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        
        $vendorId = $this->orderRepo->getUserInfo($authUserId)->vendor_id;
        
        $area = $this->orderRepo->getAreaByOrderId($order, $vendorId);
        
        if (!$area) {
            throw new NotFoundException(trans('message.areaNotFoundMsg'));
        }

        if ($order->vendor_id != 0) {
            if ($order->vendor_id != $vendorId) {
                throw new BadRequestException(trans('message.notFoundMsg'));
            }
        }

        return $order;
    }
}