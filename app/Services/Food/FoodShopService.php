<?php
namespace App\Services\Food;

use App\Exceptions\NotFoundException;
use App\Exceptions\BadRequestException;
use App\Repositories\Food\FoodShopRepository;

class FoodShopService
{
    public function __construct(FoodShopRepository $foodShopRepo)
    {
        $this->foodShopRepo = $foodShopRepo;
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
            'available_day' => json_encode(explode(',', $request->availableDay))
        ]);
    }
}