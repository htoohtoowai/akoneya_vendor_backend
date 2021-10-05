<?php

namespace App\Services\Food;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Repositories\Food\FoodMenuAddonRepository;
use App\Repositories\Food\FoodMenuOptionRepository;
use App\Repositories\Food\FoodMenuRepository;

class FoodMenuService
{
    public function __construct(FoodMenuRepository $foodMenuRepo, FoodMenuOptionRepository $foodMenuOptionRepo, FoodMenuAddonRepository $foodMenuAddonRepo)
    {
        $this->foodMenuRepo = $foodMenuRepo;
        $this->foodMenuAddonRepo = $foodMenuAddonRepo;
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

        $this->foodMenuOptionRepo->createFoodMenuOption($request->options, $foodMenu->id);
        $this->foodMenuAddonRepo->createFoodMenuAddon($request->addons, $foodMenu->id);
    }

    public function getAllFoodMenu($filter, $request)
    {
        $avaService = $this->foodMenuRepo->checkAvailableServiceWithAuthId($this->foodShopServiceCategoryId, $request->auth_user_id);

        if (!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
        $vendorUser = $this->foodMenuRepo->getUserInfo($request->auth_user_id);

        return $this->foodMenuRepo->getPaginatedByFilterAndNextIdAndAuthId($filter, $request->nextId, $vendorUser->vendor_id);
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

        if ($request->deleteOptionIds) {
            $optionData = $this->foodMenuOptionRepo->getByIdsAndFoodMenuId($request->deleteOptionIds, $foodmenuId);

            if (empty($optionData)) {
                throw new NotFoundException(trans('message.optionNotFound'));
            }

            $this->foodMenuOptionRepo->deleteOption($request->deleteOptionIds, $foodmenuId);
        }

        if ($request->deleteAddonIds) {
            $addonData = $this->foodMenuAddonRepo->getByIdsAndFoodMenuId($request->deleteAddonIds, $foodmenuId);
            if (empty($addonData)) {
                throw new NotFoundException(trans('message.addOnNotFound'));
            }
            $this->foodMenuAddonRepo->deleteAddon($request->deleteAddonIds, $foodmenuId);
        }
        $this->foodMenuRepo->updateFoodMenu($request, $data, $foodmenuId, $vendorUser->vendor_id, $foodShop->id);

        $this->foodMenuOptionRepo->createFoodMenuOption($request->options, $foodmenuId);
        $this->foodMenuAddonRepo->createFoodMenuAddon($request->addons, $foodmenuId);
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
        $this->foodMenuAddonRepo->deleteAddonByFoodMenuId($foodmenuId);
    }

    public function checkValidation($request)
    {
        $serviceCategory = $this->foodMenuRepo->getServiceCategoryById($this->foodShopServiceCategoryId);

        $foodShopCategory = $this->foodMenuRepo->checkFoodShopCategory($request->foodCategoryId);

        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        if (!$foodShopCategory) {
            throw new NotFoundException(trans('message.foodShopCategoryNotFound'));
        }
    }

    public function checkFoodMenu($request, $foodMenuId)
    {
        $userInfo = $this->foodMenuRepo->getUserInfo($request->auth_user_id);
        $data = $this->foodMenuRepo->getBypostIdAndAuthId($foodMenuId, $userInfo->vendor_id);

        if (!$data) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $this->foodMenuRepo->checkFoodMenu($request, $foodMenuId);
    }
}
