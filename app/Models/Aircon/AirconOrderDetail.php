<?php

namespace App\Models\Aircon;

use Illuminate\Database\Eloquent\Model;

class AirconOrderDetail extends Model
{
    protected $table = "aircon_service_order_details";

    protected $guarded = [];

    public $timestamps = false;

    public function airConPower()
    {
    	return $this->belongsTo(AirconPower::class,'aircon_power_id','id');
    }

    public function airConType()
    {
    	return $this->belongsTo(AirconType::class,'aircon_type_id','id');
    }

    public function serviceDetail()
    {
    	return $this->belongsTo(AirconType::class,'aircon_type_id','id');
    }

}
