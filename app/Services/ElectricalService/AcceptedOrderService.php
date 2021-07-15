<?php

namespace App\Services\ElectricalService;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use Illuminate\Http\Request;
use App\Repositories\ElectricalService\AcceptedOrderRepository;
use App\Filters\ElectricalService\AcceptedOrderFilter;

class AcceptedOrderService
{
    public function __construct(AcceptedOrderRepository $acceptedOrderRepo)
    {
        $this->acceptedOrderRepo = $acceptedOrderRepo;
        $this->inProgressStatus = config('enums.orderStatus.inProgress');
        $this->doneStatus = config('enums.orderStatus.done');
        $this->rejectedStatus = config('enums.orderStatus.rejected');
        $this->orderStatus = [
            $this->inProgressStatus,
            $this->doneStatus,
            $this->rejectedStatus
        ];
    }

    public function getAcceptedOrderList(AcceptedOrderFilter $filter, Request $request, int $serviceCategoryId)
    {
        $serviceCategory = $this->acceptedOrderRepo->getServiceCategoryData($serviceCategoryId);

        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $userInfo = $this->acceptedOrderRepo->getUserData($request->auth_user_id);
        $isIndividual = $this->acceptedOrderRepo->getVendorInformation($userInfo->vendor_id);
        if (!$isIndividual) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $orders = $this->acceptedOrderRepo->getAcceptedOrderList($filter, $userInfo->vendor_id, $serviceCategoryId, $this->orderStatus, (int) $request->nextId, $isIndividual->is_individual);

        $totalCount = $orders->count();

        if ($totalCount > 10) {
            $this->nextId = $orders[10]->id;
            unset($orders[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return [ "result" => $orders, "nextId" => $this->nextId ];
    }

    public function getOrderDetails(Request $request, int $serviceCategoryId)
    {
        $serviceCategory = $this->acceptedOrderRepo->getServiceCategoryData($serviceCategoryId);

        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $userInfo = $this->acceptedOrderRepo->getUserData($request->auth_user_id);
        $isIndividual = $this->acceptedOrderRepo->getVendorInformation($userInfo->vendor_id);
        if (!$isIndividual) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $acceptedOrder = $this->acceptedOrderRepo->getAcceptedOrderById($userInfo->vendor_id, $this->orderStatus, $request, $serviceCategoryId, $isIndividual->is_individual);

        if (!$acceptedOrder) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $acceptedOrderDetails = $this->acceptedOrderRepo->getAcceptedOrderDetailsById($acceptedOrder->id);

        return ["order" => $acceptedOrder, "orderDetails" => $acceptedOrderDetails];
    }
}
