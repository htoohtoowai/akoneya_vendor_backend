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

    public function airConServiceOrderDetail($request, $serviceCategoryId)
    {
        return $this->acceptedOrderRepo->getAirConServiceOrderDetailById($request, $serviceCategoryId);
    }
    
    public function houseKeepingServiceOrderDetail($request, $serviceCategoryId)
    {
        $serviceCategory = $this->acceptedOrderRepo->getServiceCategoryById($serviceCategoryId);
        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return $this->acceptedOrderRepo->getHouseKeepingServiceOrderDetailById($request, $serviceCategoryId);
    }
}
