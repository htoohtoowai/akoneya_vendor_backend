<?php
namespace App\Services\Food;

use App\Exceptions\NotFoundException;
use App\Exceptions\BadRequestException;
use App\Repositories\Food\FoodShopCategoryRepository;

class FoodShopCategoryService
{
    public function __construct(FoodShopCategoryRepository $foodShopCategoryRepo)
    {
        $this->foodShopCategoryRepo = $foodShopCategoryRepo;
    }

    public function getAllFoodShopCategory($authUserId, $serviceCategoryId)
    {
        $foodService = $this->foodShopCategoryRepo->checkAvailableServiceWithAuthId($serviceCategoryId, $authUserId);
        if(!$foodService) {
            throw new NotFoundException(trans('message.vendorServicePermission'));
        }
        $userInfo = $this->foodShopCategoryRepo->getUserInfo($authUserId); 

        return $this->foodShopCategoryRepo->getAllFoodShopCategory($userInfo->vendor_id);
    }

    public function createFoodShopCategory($request,$serviceCategoryId)
    {
        $foodService = $this->foodShopCategoryRepo->checkAvailableServiceWithAuthId($serviceCategoryId, $request->auth_user_id);
        if(!$foodService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
        $userInfo = $this->foodShopCategoryRepo->getUserInfo($request->auth_user_id); 

        $this->checkValidation(null, $userInfo->vendor_id, $request->name);
        
    	return $this->foodShopCategoryRepo->create(
            [
                'vendor_id' => $userInfo->vendor_id,
                'name' => $request->name
            ]
        );
    }

    public function updateFoodShopCategory($request, $categoryId)
    {
        $userInfo = $this->foodShopCategoryRepo->getUserInfo($request->auth_user_id); 

        $foodCategory = $this->foodShopCategoryRepo->getByFoodCategoryIdAndvendorId($categoryId, $userInfo->vendor_id);
        if (!$foodCategory) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $this->checkValidation($categoryId, $userInfo->vendor_id, $request->name);

        return $foodCategory->update(['name' => $request->name]);
    }

    public function checkValidation($categoryId = null, $vendorId, $name)
    {
        $name = $this->foodShopCategoryRepo->checkNameDuplication($categoryId, $vendorId, $name);
        if($name){
            throw new BadRequestException(trans('message.alreadyExistFoodshopCategory'));
        }
    }

    public function deleteFoodShopCategory($authUserId, $categoryId)
    {
        $userInfo = $this->foodShopCategoryRepo->getUserInfo($authUserId); 

        $foodCategory = $this->foodShopCategoryRepo->getByFoodCategoryIdAndvendorId($categoryId, $userInfo->vendor_id);
        if (!$foodCategory) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        return $this->foodShopCategoryRepo->delete($categoryId);
    }
}