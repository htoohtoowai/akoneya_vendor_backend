<?php
namespace App\Services\Food;

use App\Repositories\Food\FoodMenuRepository;
use App\Exceptions\NotFoundException;
use App\Exceptions\BadRequestException;

class FoodMenuService
{
    public function __construct(FoodMenuRepository $foodMenuRepo)
    {
        $this->foodMenuRepo = $foodMenuRepo;
        $this->foodShopCategoryId = config('enums.serviceCategory.foodshop');
    }

    public function createFoodMenu($request)
    {
        $this->checkValidation($request);

        $avaService = $this->foodMenuRepo->checkAvailableServiceWithAuthId($this->foodShopCategoryId,$request->auth_user_id);
        
        if(!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        return $this->foodMenuRepo->createFoodMenu($request);
    }

    public function getAllFoodMenu($request)
    {
        $avaService = $this->foodMenuRepo->checkAvailableServiceWithAuthId($this->foodShopCategoryId,$request->auth_user_id);
        
        if(!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        return $this->foodMenuRepo->getAll();
    }

    public function updateFoodMenu($request,$foodmenuId)
    {
        $this->checkValidation($request);

        $avaService = $this->foodMenuRepo->checkAvailableServiceWithAuthId($this->foodShopCategoryId,$request->auth_user_id);
        
        if(!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        return $this->foodMenuRepo->updateFoodMenu($request,$foodmenuId);
    }

    public function deleteFoodMenu($request,$foodmenuId)
    {
        $avaService = $this->foodMenuRepo->checkAvailableServiceWithAuthId($this->foodShopCategoryId,$request->auth_user_id);
        
        if(!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
        return  $this->foodMenuRepo->deleteFoodMenu($request,$foodmenuId);
    }

    public function checkValidation($request)
    {
        $serviceCategory = $this->foodMenuRepo->getServiceCategoryById($this->foodShopCategoryId);

        $foodShop = $this->foodMenuRepo->checkFoodShop($request->foodShopId); 

        $foodShopCategory = $this->foodMenuRepo->checkFoodShopCategory($request->foodShopCategoryId);

        if(!$foodShop){
            throw new BadRequestException(trans('message.serviceCategoryNotFound'));
        }
        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        if (!$foodShopCategory) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        
    }

}