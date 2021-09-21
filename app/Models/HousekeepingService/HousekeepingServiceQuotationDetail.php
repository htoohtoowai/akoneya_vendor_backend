<?php

namespace App\Models\HousekeepingService;

use Illuminate\Database\Eloquent\Model;
use App\Models\Service\ServiceType;

class HousekeepingServiceQuotationDetail extends Model
{
    protected $table = "housekeeping_service_quotation_details";
    protected $guarded = [];
    public $timestamps = false;

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class, 'service_type_id', 'id');
    }
}
