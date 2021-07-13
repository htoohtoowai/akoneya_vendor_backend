<?php

namespace App\Services\Food;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Repositories\Food\FoodMenuRepository;
use App\Repositories\Food\FoodShopCategoryRepository;
use App\Repositories\Food\FoodShopRepository;

class FoodShopService
{
    public function __construct(FoodShopRepository $foodShopRepo, FoodShopCategoryRepository $foodShopCategoryRepo, FoodMenuRepository $foodMenuRepo)
    {
        $this->foodShopRepo = $foodShopRepo;
        $this->foodMenuRepo = $foodMenuRepo;
        $this->foodShopCategoryRepo = $foodShopCategoryRepo;
        $this->serviceCategoryId = config('enums.serviceCategory.foodshop');
    }

    public function updateAvailabeTime($request, $id)
    {
        $avaService = $this->foodShopRepo->checkAvailableServiceWithAuthId($this->serviceCategoryId, $request->auth_user_id);
        if (!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        $userInfo = $this->foodShopRepo->getUserInfo($request->auth_user_id);

        $foodShop = $this->foodShopRepo->checkFoodShopByVendorId($id, $userInfo->vendor_id);
        if (!$foodShop) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return $foodShop->update([
            'available_from' => $request->fromTime,
            'available_to' => $request->toTime,
            'available_day' => json_encode(explode(',', $request->availableDay)),
        ]);
    }

    public function checkSetup($request)
    {
        $vendorId = $this->foodShopRepo->getUserInfo($request->auth_user_id)->vendor_id;

        $category = $this->foodShopCategoryRepo->getCategoryByAuthId($vendorId);

        $menu = $this->foodMenuRepo->getMenuByAuthId($vendorId);

        if ($category && $menu) {
            return true;
        }

        return false;
    }
}
