<?php 

namespace App\Services\ElectricalService;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Repositories\ElectricalService\OrderRepository;
use App\Repositories\VendorServices\VendorRepository;
use App\Filters\ElectricalService\DateFilter;
use Illuminate\Http\Request;

class OrderService 
{
    public function __construct(OrderRepository $orderRepo,VendorRepository $vendorRepo)
    {
        $this->orderRepo = $orderRepo;
        $this->vendorRepo = $vendorRepo;
        $this->houseKeepingId = config('enums.houseKeepingId');
    }

    public function getOrderList(DateFilter $filter, Request $request)
    {
        $userInfo = $this->orderRepo->getUserInfoByAuthId($request->auth_user_id);

        $availableService = $this->orderRepo->checkAvailableServiceByAuthId($request->auth_user_id);

        if (!$availableService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        $areas = $this->orderRepo->getServiceAreaList($userInfo->vendor_id);

        if ($areas->isEmpty()) {
            return ['result' => [], 'nextId' => null];
        }

        foreach ($areas as $area) {
            $zones[] = $area->zone_id;
            $township[] = $area->township_id;
        }

        $orderVendorInfo = $this->orderRepo->getOrderVendorInfo($userInfo->vendor_id);
        $isIndividual = $this->orderRepo->getVendorInformation($userInfo->vendor_id);
        $nextId = $request->nextId;

        $orders = $this->orderRepo->getOrderList($filter,(int) $nextId, $zones, $township, $orderVendorInfo, $isIndividual->is_individual);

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
        $vendorId = $this->orderRepo->getUserInfo($authUserId)->vendor_id;
        $isIndividual = $this->orderRepo->getVendorInformation($vendorId);

        $order = $this->orderRepo->getPendingOrderById($id, $isIndividual->is_individual);

        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        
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