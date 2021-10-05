<?php

namespace App\Models\Aircon;

use App\Models\Aircon\AirconPower;
use App\Models\Aircon\AirconType;
use App\Models\Order;
use App\Models\Service\ServiceType;
use Illuminate\Database\Eloquent\Model;

class SurveyInformation extends Model
{
    protected $table = "aircon_survey_information";
    protected $guarded = [];
    public $timestamps = false;

    protected $casts = [
        'is_free_test' => 'boolean',
    ];

    public function serviceType()
    {
    	return $this->hasOne(ServiceType::class,'id','service_type_id');
    }

    public function airconType()
    {
    	return $this->hasOne(AirconType::class,'id','aircon_type_id');
    }

    public function airconPower()
    {
    	return $this->hasOne(AirconPower::class,'id','aircon_power_id');
    }

    public function order()
    {
    	return $this->hasOne(Order::class,'id','order_id');
    }
}
