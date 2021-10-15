<?php

namespace App\Repositories;

use App\Models\Customer;
use App\Models\ExperienceLevel;

class CustomerRepository extends BaseRepository
{
    public function __construct(Customer $model)
    {
        $this->model = $model;
    }

    public function updatePointToCustomer($id, $point)
    {
        $customer = $this->getById($id);
        $updatePoint = $customer->point + $point;
        $customer->update(['point' => $updatePoint]);
    }

    public function updateRewardPointAndLevel($expPointHistory)
    {
        $expLevelId = null;
        $memberLevelId = null;
        $totalPoint = $expPointHistory->increment_exp_point + $expPointHistory->current_exp_point;

        $expLevel =  ExperienceLevel::where('from_exp_point', '<=', $totalPoint)->where('to_exp_point', '>=', $totalPoint)->first();
        if ($expLevel) {
            $expLevelId = $expLevel->id;
        }

        foreach (config('member_levels.memberLevels') as $memberLevel) {
            if ($expLevelId >= $memberLevel['from'] && $expLevelId <= $memberLevel['to']) {
                $memberLevelId = $memberLevel['id'];
            }
        }

        $customer = $this->getById($expPointHistory->client_user_id);
        $customer->update([
            'exp_point' => $totalPoint,
            'member_level_id' => $memberLevelId,
            'exp_level_id' => $expLevelId,
        ]);
    }
}
