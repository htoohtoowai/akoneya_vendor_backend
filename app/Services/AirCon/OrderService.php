<?php
namespace App\Services\AirCon;

use App\Repositories\AirCon\OrderRepository;
use App\Exceptions\NotFoundException;
use App\Repositories\VendorServices\VendorRepository;
use App\Models\Customer;

class OrderService
{
    public function __construct(OrderRepository $orderRepo,VendorRepository $vendorRepo,Customer $customerModel)
    {
        $this->orderRepo = $orderRepo;
        $this->vendorRepo = $vendorRepo;
        $this->customerModel = $customerModel;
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
        
        return $this->orderRepo->orderDetailAccept($id, $request);
    
    }

    public function changeOrderStatus($serviceCategoryId, $orderId, $orderStatus)
    {
        
        return $this->orderRepo->changeOrderStatus($serviceCategoryId, $orderId, $orderStatus);
    
    }

    public function orderConfirm($request)
    {
        $this->checkValidation($request);
        return $this->orderRepo->orderConfirm($request);
    }

    public function checkValidation($request)
    {
        $serviceCategory = $this->vendorRepo->getServiceCategoryID($request->serviceCategoryId);
        $orderId = $this->orderRepo->getById($request->orderId);
        $customerId = $this->customerModel->where('id',$request->customerId)->first();

        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        if (!$orderId) {
            throw new NotFoundException(trans('message.orderIdNotFound'));
        }
        if (!$customerId) {
            throw new NotFoundException(trans('message.customerNotFound'));
        }
    }

}