<?php

namespace App\Models\HousekeepingService;

use App\Models\Order;
use App\Models\Service\ServiceType;
use Illuminate\Database\Eloquent\Model;

class SurveyInformation extends Model
{
    protected $table = "housekeeping_survey_information";
    protected $guarded = [];
    public $timestamps = false;

    public function serviceType()
    {
    	return $this->hasOne(ServiceType::class,'id','service_type_id');
    }

    public function order()
    {
    	return $this->hasOne(Order::class,'id','order_id');
    }
}
