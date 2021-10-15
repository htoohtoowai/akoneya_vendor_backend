<?php
namespace App\Services;

use App\Repositories\ExperiencePointHistoryRepository;
use App\Repositories\ServiceCategoryRepository;

class ExperiencePointHistoryService
{
    public function __construct(ExperiencePointHistoryRepository $expPointHistoryRepo, ServiceCategoryRepository $serviceCategoryRepo)
    {
        $this->expPointHistoryRepo = $expPointHistoryRepo;
        $this->serviceCategoryRepo = $serviceCategoryRepo;
    }

    public function storeRewardExperiencePointHistory($serviceCategoryId, $order)
    {
        $serviceCategory = $this->serviceCategoryRepo->getById($serviceCategoryId);
        $firstOrder = $this->expPointHistoryRepo->checkFirstOrderSuccess($order->customer_id, $serviceCategory->client_noti_category_id);
        if ($firstOrder){
            $expPointCategoryId = config('enums.rewardExpCategory.newSuccessOrder');
        } else{
            $expPointCategoryId = config('enums.rewardExpCategory.firstSuccessOrder');
        }
       return $this->expPointHistoryRepo->storeRewardExperiencePoint($order, $serviceCategory->client_noti_category_id, $expPointCategoryId);
    }

}