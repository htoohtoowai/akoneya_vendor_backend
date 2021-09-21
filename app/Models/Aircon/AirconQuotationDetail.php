<?php

namespace App\Models\Aircon;

use Illuminate\Database\Eloquent\Model;
use App\Models\Service\ServiceType;

class AirconQuotationDetail extends Model
{
    protected $table = "aircon_quotation_details";

    protected $guarded = [];

    protected $casts = [
        'is_free_test' => 'boolean',
    ];

    public $timestamps = false;


    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class, 'service_type_id', 'id');
    }
}
