<?php
namespace App\Services;

use App\Repositories\RewardPointHistoryRepository;
use App\Repositories\ServiceCategoryRepository;

class RewardPointHistoryService
{
    public function __construct(RewardPointHistoryRepository $rewardPointHistoryRepo, ServiceCategoryRepository $serviceCategoryRepo)
    {
        $this->rewardPointHistoryRepo = $rewardPointHistoryRepo;
        $this->serviceCategoryRepo = $serviceCategoryRepo;
    }

    public function storeRewardPointHistory($serviceCategoryId, $customerId)
    {
        $serviceCategory = $this->serviceCategoryRepo->getById($serviceCategoryId);
        return $this->rewardPointHistoryRepo->storeRewardPoint($customerId, $serviceCategory->client_noti_category_id, config('enums.rewardPointCategory.successOrder'));
    }
}