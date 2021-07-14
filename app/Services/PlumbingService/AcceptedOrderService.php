<?php

namespace App\Services\PlumbingService;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Repositories\PlumbingService\AcceptedOrderRepository;
use Illuminate\Http\Request;

class AcceptedOrderService
{
    public function __construct(AcceptedOrderRepository $acceptedOrderRepo)
    {
        $this->acceptedOrderRepo = $acceptedOrderRepo;
    }

    public function getAcceptedOrderLists($filter, $request, $serviceCategoryId)
    {
        return $this->acceptedOrderRepo->getAcceptedOrderListByServiceId($filter, $request, $serviceCategoryId);
    }

    public function getOrderDetails($request, $serviceCategoryId)
    {
        return $this->acceptedOrderRepo->getOrderDetails($request, $serviceCategoryId);
    }
}