<?php

namespace App\Services\ElectricalService;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use Illuminate\Http\Request;
use App\Repositories\ElectricalService\AcceptedOrderRepository;


class AcceptedOrderService 
{
    public function __construct(AcceptedOrderRepository $orderRepo)
    {
        $this->orderRepo = $orderRepo;
    }

    public function getOrderDetails(Request $request, int $serviceCategoryId)
    {
        return $this->orderRepo->getOrderDetailsById($request, $serviceCategoryId);
    }
}