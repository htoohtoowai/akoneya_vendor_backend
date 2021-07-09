<?php

namespace App\Services\Food;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Repositories\Food\FoodOrderRepository;

class FoodOrderService
{
    public function __construct(FoodOrderRepository $foodOrderRepo)
    {
        $this->foodOrderRepo = $foodOrderRepo;
        $this->foodShopCategoryId = config('enums.serviceCategory.foodshop');
    }

    public function getAllFoodOrder($foodOrderFilter, $request, $nextId)
    {
        $avaService = $this->foodOrderRepo->checkAvailableServiceWithAuthId($this->foodShopCategoryId, $request->auth_user_id);

        if (!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        return $this->foodOrderRepo->getAllFoodOrder($foodOrderFilter, $request, $nextId);
    }

    public function getOrderDeatil($id, $authId)
    {
        $vendorUser = $this->foodOrderRepo->getUserInfo($authId);

        $data = $this->foodOrderRepo->getBypostIdAndAuthId($id, $vendorUser->vendor_id);
        if (!$data) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return $data;
    }
}
