<?php

namespace App\Models\HousekeepingService;

use Illuminate\Database\Eloquent\Model;
use App\Models\Service\ServiceType;
use App\Models\Quotation;

class HousekeepingServiceQuotationDetail extends Model
{
    protected $table = "housekeeping_service_quotation_details";
    protected $guarded = [];
    public $timestamps = false;

    protected $casts = [
        'is_free_test' => 'boolean',
    ];
    
    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class, 'service_type_id', 'id');
    }
    public function quotation()
    {
        return $this->belongsTo(Quotation::class, 'quotation_id', 'id');
    }
}
