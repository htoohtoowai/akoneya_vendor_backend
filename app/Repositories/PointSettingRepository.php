<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use App\Models\PointSetting;

class PointSettingRepository extends BaseRepository
{
	public function __construct(PointSetting $model)
	{
        $this->model = $model;
	}

	public function getPointSetting($serviceCategoryId)
    {
        return $this->model->where('service_category_id',$serviceCategoryId)->whereDate('from_date','<=',date('Y-m-d'))->whereDate('to_date','>=',date('Y-m-d'))->first();
    }
}