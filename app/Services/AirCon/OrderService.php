<?php
namespace App\Services\AirCon;

use App\Repositories\Aircon\OrderRepository;
use App\Exceptions\NotFoundException;
use App\Repositories\VendorServices\VendorRepository;
use App\Models\Customer;
use App\Exceptions\BadRequestException;

class OrderService
{
    public function __construct(OrderRepository $orderRepo,VendorRepository $vendorRepo,Customer $customerModel)
    {
        $this->orderRepo = $orderRepo;
        $this->vendorRepo = $vendorRepo;
        $this->customerModel = $customerModel;
        $this->houseKeepingId = config('enums.houseKeepingId');
    }

    public function getAirConOrderLists($filter, $request)
    {
        return $this->orderRepo->getAirconOrderListByAuthId($filter, $request);
    }

    public function getOrderLists($filter, $request, $serviceCategoryId)
    {
        return $this->orderRepo->getOrderListByServiceIdAndAuthId($filter, $request, $serviceCategoryId);
    }

    public function orderDetail($id,$authUserId)
    {
        
        $order = $this->orderRepo->getPendingOrderById($id);

        $vendorId =  $this->orderRepo->getUserInfo($authUserId)->vendor_id;

        $area = $this->orderRepo->getAreaByOrderId($order);

        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        if (!$area) {
            throw new NotFoundException(trans('message.areaNotFoundMsg'));
        }

        if($order->vendor_id !=0){

            if($order->vendor_id !=$vendorId)
            {            
                throw new BadRequestException(trans('message.notFoundMsg'));
            }
        }

        return $order;
    }

    public function orderConfirm($request)
    {
        $this->checkValidation($request);
        $serviceCategory = $this->vendorRepo->getServiceCategoryID($request->serviceCategoryId);
        return $this->orderRepo->orderConfirm($request,$serviceCategory->id);
    }

    public function checkValidation($request)
    {
        $serviceCategory = $this->vendorRepo->getServiceCategoryID($request->serviceCategoryId);
        $order = $this->orderRepo->getById($request->orderId);

        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        if (!$order) {
            throw new NotFoundException(trans('message.orderIdNotFound'));
        }

        if ($request->serviceCategoryId == $this->houseKeepingId && !$order->is_individual) {
            $validator = validator(request()->all(), [
                'arrivalTime' => 'required'
            ]);

            if ($validator->fails()) {
                throw new NotFoundException(config('message.arrivalTimeRequired'));
            }
        } else {
            $validator = validator(request()->all(), [
                'estDuration' => 'required'
            ]);

            if ($validator->fails()) {
                throw new NotFoundException(config('message.estDurationRequired'));
            }
        }
    }

    public function doneOrder($serviceCategoryId, $orderId, $request)
    {
        return $this->orderRepo->doneOrder($serviceCategoryId, $orderId, $request);
    }

    public function cancelOrder($serviceCategoryId, $orderId, $request)
    {
        return $this->orderRepo->cancelOrder($serviceCategoryId, $orderId, $request);
    }

    public function updateTransaction($request)
    {
        $this->checkValidation($request);
        return $this->orderRepo->updateTransaction($request);
    }

}