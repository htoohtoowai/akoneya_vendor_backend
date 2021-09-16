<?php

namespace App\Services\RiderQueue;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Repositories\Food\FoodOrderRepository;
use App\Repositories\RiderQueue\RiderQueueRepository;

class RiderQueueService
{
    public function __construct(FoodOrderRepository $foodOrderRepo, RiderQueueRepository $riderQueueRepo)
    {
        $this->foodOrderRepo = $foodOrderRepo;
        $this->riderQueueRepo = $riderQueueRepo;
        $this->foodShopServiceCategoryId = config('enums.serviceCategory.foodshop');
    }

    public function searchRider()
    {
        return  $this->foodOrderRepo->assignRider();
    }

    public function acceptRider($orderId, $request)
    {
        $order = $this->foodOrderRepo->getById($orderId);
        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return $this->riderQueueRepo->acceptRiderStatusChange($orderId, $request);
    }
}
