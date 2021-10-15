<?php

namespace App\Repositories;

use App\Models\Customer;
use App\Models\ExperienceCategory;
use App\Models\ExperiencePointHistory;

class ExperiencePointHistoryRepository extends BaseRepository
{
    public function __construct(ExperiencePointHistory $model)
    {
        $this->model = $model;
    }

    public function checkFirstOrderSuccess($customerId, $clientNotiCategoryId)
    {
        return $this->model->where('client_user_id', $customerId)
                            ->where('client_noti_service_category_id', $clientNotiCategoryId)
                            ->where('reward_exp_point_category_id', config('enums.rewardExpCategory.firstSuccessOrder'))->first();
    }

    public function storeRewardExperiencePoint($order, $clientNotiCategoryId, $expPointCategoryId)
    {
        $expcategory = ExperienceCategory::select('target_exp_point')->where('id', $expPointCategoryId)->first();
  
        $customer = Customer::select('exp_point')->where('id', $order->customer_id)->first();

        return $this->model->create([
            'client_user_id' => $order->customer_id,
            'client_noti_service_category_id' => $clientNotiCategoryId,
            'reward_exp_point_category_id' => $expPointCategoryId,
            'order_id' => $order->id,
            'increment_exp_point' => $expcategory->target_exp_point,
            'current_exp_point' => $customer->exp_point,
            'created_at' => now()
        ]);
    }
}
