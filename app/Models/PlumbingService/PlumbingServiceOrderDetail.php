<?php

namespace App\Models\PlumbingService;

use Illuminate\Database\Eloquent\Model;
use App\Models\Service\ServiceType;

class PlumbingServiceOrderDetail extends Model
{
    protected $table = "water_plumbing_order_details";

    protected $guarded = [];

    public $timestamps = false;

    public function serviceType()
    {
    	return $this->belongsTo(ServiceType::class,'service_type_id','id');
    }

    

}
