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