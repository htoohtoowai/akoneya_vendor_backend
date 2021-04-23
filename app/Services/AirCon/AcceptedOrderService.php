<?php
namespace App\Services\Aircon;

use App\Repositories\Aircon\AcceptedOrderRepository;
use App\Exceptions\NotFoundException;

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

    public function getOrderDetail($request, $serviceCategoryId)
    {
        return $this->acceptedOrderRepo->getOrderDetailById($request, $serviceCategoryId);
    }
   

}