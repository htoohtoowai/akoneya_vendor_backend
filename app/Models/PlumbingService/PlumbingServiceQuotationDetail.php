<?php

namespace App\Models\PlumbingService;

use App\Models\Service\ServiceType;
use Illuminate\Database\Eloquent\Model;

class PlumbingServiceQuotationDetail extends Model
{
    protected $table = "water_plumbing_quotation_details";
    protected $guarded = [];
    public $timestamps = false;

    protected $casts = [
        'is_free_test' => 'boolean',
    ];

    public function serviceType()
    {
    	return $this->hasOne(ServiceType::class,'id','service_type_id');
    }


}
