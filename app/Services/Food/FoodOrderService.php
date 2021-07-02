<?php
namespace App\Services\Food;

use App\Repositories\Food\FoodOrderRepository;
use App\Exceptions\NotFoundException;
use App\Exceptions\BadRequestException;

class FoodOrderService
{
    public function __construct(FoodOrderRepository $foodOrderRepo)
    {
        $this->foodOrderRepo = $foodOrderRepo;
        $this->foodShopCategoryId = config('enums.serviceCategory.foodshop');
    }

    public function getAllFoodOrder($request, $nextId)
    {
        $avaService = $this->foodOrderRepo->checkAvailableServiceWithAuthId($this->foodShopCategoryId,$request->auth_user_id);
        
        if(!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        return $this->foodOrderRepo->getAllFoodOrder($request, $nextId);
    }

}