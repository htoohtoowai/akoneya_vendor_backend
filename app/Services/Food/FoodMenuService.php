<?php

namespace App\Services\Food;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Repositories\Food\FoodMenuOptionRepository;
use App\Repositories\Food\FoodMenuRepository;

class FoodMenuService
{
    public function __construct(FoodMenuRepository $foodMenuRepo, FoodMenuOptionRepository $foodMenuOptionRepo)
    {
        $this->foodMenuRepo = $foodMenuRepo;
        $this->foodMenuOptionRepo = $foodMenuOptionRepo;
        $this->foodShopServiceCategoryId = config('enums.serviceCategory.foodshop');
    }

    public function createFoodMenu($request)
    {
        $this->checkValidation($request);

        $vendorUser = $this->foodMenuRepo->getUserInfo($request->auth_user_id);

        $foodShop = $this->foodMenuRepo->getFoodShopByAuthId($vendorUser->vendor_id);

        if (!$foodShop) {
            throw new BadRequestException(trans('message.foodShopNotFound'));
        }
        $avaService = $this->foodMenuRepo->checkAvailableServiceWithAuthId($this->foodShopServiceCategoryId, $request->auth_user_id);

        if (!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        $foodMenu = $this->foodMenuRepo->createFoodMenu($request, $foodShop->id, $vendorUser->vendor_id);

        return $this->foodMenuOptionRepo->createFoodMenuOption($request->options, $foodMenu->id);
    }

    public function getAllFoodMenu($request)
    {
        $avaService = $this->foodMenuRepo->checkAvailableServiceWithAuthId($this->foodShopServiceCategoryId, $request->auth_user_id);

        if (!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        return $this->foodMenuRepo->getPaginatedByNextId($request->nextId);
    }

    public function updateFoodMenu($request, $foodmenuId)
    {
        $this->checkValidation($request);

        $avaService = $this->foodMenuRepo->checkAvailableServiceWithAuthId($this->foodShopServiceCategoryId, $request->auth_user_id);

        if (!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
        $vendorUser = $this->foodMenuRepo->getUserInfo($request->auth_user_id);
        $data = $this->foodMenuRepo->getBypostIdAndAuthId($foodmenuId, $vendorUser->vendor_id);

        if (!$data) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $foodShop = $this->foodMenuRepo->getFoodShopByAuthId($vendorUser->vendor_id);

        if (!$foodShop) {
            throw new BadRequestException(trans('message.foodShopNotFound'));
        }

        $this->validationForMenuOptionCount($request->options, $request->deleteOptionIds, $foodmenuId);

        if ($request->deleteOptionIds) {
            $optionData = $this->foodMenuOptionRepo->getByIdsAndFoodMenuId($request->deleteOptionIds, $foodmenuId);

            if (empty($optionData)) {
                throw new NotFoundException(trans('message.optionNotFound'));
            }

            $this->foodMenuOptionRepo->deleteOption($request->deleteOptionIds, $foodmenuId);
        }

        $this->foodMenuRepo->updateFoodMenu($request, $data, $foodmenuId, $vendorUser->vendor_id, $foodShop->id);

        return $this->foodMenuOptionRepo->createFoodMenuOption($request->options, $foodmenuId);
    }

    public function deleteFoodMenu($request, $foodmenuId)
    {
        $avaService = $this->foodMenuRepo->checkAvailableServiceWithAuthId($this->foodShopServiceCategoryId, $request->auth_user_id);

        if (!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        $userInfo = $this->foodMenuRepo->getUserInfo($request->auth_user_id);
        $data = $this->foodMenuRepo->getBypostIdAndAuthId($foodmenuId, $userInfo->vendor_id);

        if (!$data) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $data->delete();
        $this->foodMenuOptionRepo->deleteOptionByFoodMenuId($foodmenuId);
    }

    public function checkValidation($request)
    {
        $serviceCategory = $this->foodMenuRepo->getServiceCategoryById($this->foodShopServiceCategoryId);

        $foodShopCategory = $this->foodMenuRepo->checkFoodShopCategory($request->foodShopCategoryId);

        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        if (!$foodShopCategory) {
            throw new NotFoundException(trans('message.foodShopCategoryNotFound'));
        }
    }

    public function validationForMenuOptionCount($options = null, $deleteOptionIds = null, $foodmenuId)
    {
        $totalOptionCount = $this->foodMenuOptionRepo->getByFoodMenuId($foodmenuId)->count();

        if ($options) {
            $totalOptionCount = $totalOptionCount + count($options);
        }
        if ($deleteOptionIds) {
            $totalOptionCount = $totalOptionCount - count($deleteOptionIds);
        }

        if ($totalOptionCount < 1) {
            throw new BadRequestException(trans('message.optionRequired'));
        }
    }
}
