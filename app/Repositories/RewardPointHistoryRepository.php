<?php

namespace App\Repositories;

use App\Models\Customer;
use App\Models\RewardPointCategory;
use App\Models\RewardPointHistory;

class RewardPointHistoryRepository extends BaseRepository
{
    public function __construct(RewardPointHistory $model)
    {
        $this->model = $model;
    }

    public function storeRewardPoint($customerId, $clientNotiCategoryId, $expPointCategoryId)
    {
        $pointCategory = RewardPointCategory::select('target_point')->where('id', $expPointCategoryId)->first();
  
        $customer = Customer::select('point')->where('id', $customerId)->first();

        return $this->model->create([
            'client_user_id' => $customerId,
            'client_noti_service_category_id' => $clientNotiCategoryId,
            'reward_point_category_id' => $expPointCategoryId,
            'increment_point' => $pointCategory->target_point,
            'current_point' => $customer->point,
            'created_at' => now()
        ]);
    }
}
