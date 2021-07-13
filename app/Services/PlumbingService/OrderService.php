<?php

namespace App\Services\PlumbingService;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Repositories\PlumbingService\OrderRepository;
use App\Repositories\VendorServices\VendorRepository;
use Illuminate\Http\Request;

class OrderService
{
    public function __construct(OrderRepository $orderRepo,VendorRepository $vendorRepo)
    {
        $this->orderRepo = $orderRepo;
        $this->vendorRepo = $vendorRepo;
        $this->plumbingServiceCatId = config('enums.serviceCategory.plumbing');
    }

    public function getOrderList($filter, Request $request)
    {
        $userInfo = $this->orderRepo->getUserInfo($request->auth_user_id);

        $availableService = $this->orderRepo->checkAvailableServiceWithAuthId($this->plumbingServiceCatId, $request->auth_user_id);

        if (!$availableService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        $areas = $this->orderRepo->getSerivceArealistByVendorIdAndServiceId($userInfo->vendor_id, $this->plumbingServiceCatId);

        if ($areas->isEmpty()) {
            return ['result' => [], 'nextId' => null];
        }

        foreach ($areas as $area) {
            $zones[] = $area->zone_id;
            $township[] = $area->township_id;
        }

        $orderVendorInfo = $this->orderRepo->getOrderVendorInfo($userInfo->vendor_id);

        $orders = $this->orderRepo->getOrderList($filter, $request->nextId, $zones, $township, $orderVendorInfo);

        $totalCount = $orders->count();
        if ($totalCount > 10) {
            $this->nextId = $orders[10]->id;
            unset($orders[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ['result' => $orders, 'nextId' => $this->nextId];
    }
    
    public function getOrderDetails($id, $authUserId)
    {
        $order = $this->orderRepo->getPendingOrderById($id);
        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        
        // $vendorId = $this->orderRepo->getUserInfo($authUserId)->vendor_id;
        
        // $area = $this->orderRepo->getAreaByOrderId($order, $vendorId);

        // if (!$area) {
        //     throw new NotFoundException(trans('message.areaNotFoundMsg'));
        // }

        // if ($order->vendor_id != 0) {
        //     if ($order->vendor_id != $vendorId) {
        //         throw new BadRequestException(trans('message.notFoundMsg'));
        //     }
        // }

        // return $order;
    }

    public function confirmOrder($request)
    {
        
        $this->checkValidation($request);
        $serviceCategory = $this->vendorRepo->getServiceCategoryID($request->serviceCategoryId);
  
        return $this->orderRepo->orderConfirm($request, $serviceCategory->id);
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

        if ($request->serviceCategoryId == $this->plumbingServiceCatId && !$order->is_individual) {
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
}