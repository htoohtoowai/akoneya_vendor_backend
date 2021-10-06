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
        $this->openingDaily = config('enums.foodShop.timeSetup.openingDaily');
        $this->weeklyCloseDate = config('enums.foodShop.timeSetup.weeklyCloseDate');
        $this->daily = config('enums.foodShop.timeSetup.daily');
        $this->closeByDateRange = config('enums.foodShop.openCloseStatus.closeByDateRange');
        $this->closeForToday =  config('enums.foodShop.openCloseStatus.closeForToday');
        $this->open =  config('enums.foodShop.openCloseStatus.open');
    }

    public function updateTimeSetup($request)
    {
        $foodShop = $this->validateToGetFoodShop($request);

        if(!in_array($request->setupType,[0,1])) throw new NotFoundException(trans('message.notFoundMsg'));
    
        if($request->setupType == $this->openingDaily){
            return $foodShop->update([
                'available_from' => $request->availableFrom,
                'available_to' => $request->availableTo,
                'available_day' => json_encode(explode(',', $this->daily)),
            ]);
        }

        $dates = $this->getDatesWithoutCloseDays($request->weeklyClosedays);

        return $foodShop->update([
            'available_from' => $request->availableFrom,
            'available_to' => $request->availableTo,
            'available_day' => json_encode(explode(',', $dates)),
        ]);
    }

    public function getDatesWithoutCloseDays($closeDates)
    {
        $closeDates = explode(',', $closeDates);
        $dates = explode(',', $this->daily);
        foreach($dates as $key => $val){
            if(in_array($val,$closeDates)) unset($dates[$key]);
        }
        return implode(',', $dates);
    }

    public function validateToGetFoodShop($request)
    {
        $avaService = $this->foodShopRepo->checkAvailableServiceWithAuthId($this->serviceCategoryId, $request->auth_user_id);
        if (!$avaService) throw new BadRequestException(trans('message.vendorServicePermission'));

        $userInfo = $this->foodShopRepo->getUserInfo($request->auth_user_id);

        $foodShop = $userInfo->vendor->foodShop;
        if (!$foodShop) throw new NotFoundException(trans('message.notFoundMsg'));

        return $foodShop;
    }

    public function changeTimeStatus($request)
    {
        $foodShop = $this->validateToGetFoodShop($request);

        if(!in_array($request->status,range(0,3))) throw new NotFoundException(trans('message.notFoundMsg'));
        
        if($request->status == $this->closeByDateRange){
            $today = date('Ymd');
            $closeStartDate = str_replace('-', '', $request->closeStartDate);
            $closeEndDate = str_replace('-', '', $request->closeStartDate);

            if($today >= $closeStartDate && $today <= $closeEndDate){
                return $foodShop->update([
                    'status' => $request->status,
                    'close_start_date' => $request->closeStartDate,
                    'close_end_date' => $request->closeEndDate,
                ]);
            }
          
            return $foodShop->update([
                'status' => $foodShop->status == $request->status ? $this->open : $foodShop->status,
                'close_start_date' => $request->closeStartDate,
                'close_end_date' => $request->closeEndDate,
            ]);
        }

        if($request->status == $this->closeForToday){
            return $foodShop->update([
                'close_today_date' => date('Y-m-d')
            ]);
        }

        if($request->status == $this->open){
            return $foodShop->update([
                'status' => $request->status,
                'close_today_date' => null
            ]);
        }

        return $foodShop->update([
            'status' => $request->status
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
