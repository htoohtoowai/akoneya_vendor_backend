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
        $data =  $this->orderRepo->orderInfoById($id,$authUserId);
        if (!$data) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $order = $this->orderRepo->getByOrderStatusAndId($id);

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