<?php
namespace App\Services\AirCon;

use App\Repositories\Aircon\OrderRepository;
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

    public function orderConfirm($request)
    {
        $this->checkValidation($request);
        $serviceCategory = $this->vendorRepo->getServiceCategoryID($request->serviceCategoryId);
        return $this->orderRepo->orderConfirm($request,$serviceCategory->id);
    }

    public function checkValidation($request)
    {
        $serviceCategory = $this->vendorRepo->getServiceCategoryID($request->serviceCategoryId);
        $orderId = $this->orderRepo->getById($request->orderId);

        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        if (!$orderId) {
            throw new NotFoundException(trans('message.orderIdNotFound'));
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