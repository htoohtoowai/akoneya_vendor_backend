<?php

namespace App\Services\Food;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Repositories\Food\FoodMenuAddonRepository;
use App\Repositories\Food\FoodMenuOptionRepository;
use App\Repositories\Food\FoodMonthlyReportRepository;

class FoodMonthlyReportService
{
    public function __construct(FoodMonthlyReportRepository $foodMonthlyReportRepo, FoodMenuOptionRepository $foodMenuOptionRepo, FoodMenuAddonRepository $foodMenuAddonRepo)
    {
        $this->foodMonthlyReportRepo = $foodMonthlyReportRepo;
        $this->foodMenuAddonRepo = $foodMenuAddonRepo;
        $this->foodMenuOptionRepo = $foodMenuOptionRepo;
        $this->foodShopServiceCategoryId = config('enums.serviceCategory.foodshop');
    }

    public function getFoodMenu($filter, $request)
    {
        $avaService = $this->foodMonthlyReportRepo->checkAvailableServiceWithAuthId($this->foodShopServiceCategoryId, $request->auth_user_id);

        if (!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
        $vendorUser = $this->foodMonthlyReportRepo->getUserInfo($request->auth_user_id);

        return $this->foodMonthlyReportRepo->getPaginatedByFilterAndNextIdAndAuthId($filter, $request->nextId, $vendorUser->vendor_id);
    }

}
