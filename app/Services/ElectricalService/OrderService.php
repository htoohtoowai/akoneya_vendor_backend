<?php 

namespace App\Services\ElectricalService;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Repositories\ElectricalService\OrderRepository;
use App\Repositories\VendorServices\VendorRepository;

class OrderService 
{
    public function __construct(OrderRepository $orderRepo,VendorRepository $vendorRepo)
    {
        $this->orderRepo = $orderRepo;
        $this->vendorRepo = $vendorRepo;
        $this->houseKeepingId = config('enums.houseKeepingId');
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

    public function confirmOrder($request)
    {
        
        $this->checkValidation($request);
        $serviceCategory = $this->vendorRepo->getServiceCategoryID($request->serviceCategoryId);
  
        return $this->orderRepo->orderConfirm($request, $serviceCategory->id);
    }

    public function checkValidation($request)
    {   
        $order = $this->orderRepo->getById($request->orderId);
        if (!$order) {
            throw new NotFoundException(trans('message.orderIdNotFound'));
        }

        if ($request->serviceCategoryId == $this->houseKeepingId && !$order->is_individual) {
            $validator = validator(request()->all(), [
                'arrivalTime' => 'required',
            ]);

            if ($validator->fails()) {
                throw new NotFoundException(config('message.arrivalTimeRequired'));
            }
        } else {
            $validator = validator(request()->all(), [
                'estDuration' => 'required',
            ]);

            if ($validator->fails()) {
                throw new NotFoundException(config('message.estDurationRequired'));
            }
        }
    }

    public function cancelOrder($orderId, $request)
    {
        return $this->orderRepo->cancelOrder( $orderId, $request);
    }
}