<?php

namespace App\Models\ElectricalService;

use Illuminate\Database\Eloquent\Model;
use App\Models\Service\ServiceType;

class ElectricalServiceQuotationDetail extends Model
{
    protected $table = "electrical_service_quotation_details";
    protected $guarded = [];
    public $timestamps = false;

    public function serviceType()
    {
    	return $this->belongsTo(ServiceType::class,'service_type_id','id');
    }
}
