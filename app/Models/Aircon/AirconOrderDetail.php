<?php

namespace App\Models\Aircon;

use Illuminate\Database\Eloquent\Model;
use App\Models\Service\ServiceType;

class AirconOrderDetail extends Model
{
    protected $table = "aircon_service_order_details";

    protected $guarded = [];

    public $timestamps = false;

    public function airConPower()
    {
        return $this->belongsTo(AirconPower::class, 'aircon_power_id', 'id');
    }

    public function airConType()
    {
        return $this->belongsTo(AirconType::class, 'aircon_type_id', 'id');
    }

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class, 'service_type_id', 'id');
    }
    public function media()
    {
        return $this->hasMany(OrderMedia::class, 'order_detail_id', 'id');
    }
}
