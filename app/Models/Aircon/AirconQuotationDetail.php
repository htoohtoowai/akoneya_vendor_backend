<?php

namespace App\Models\Aircon;

use Illuminate\Database\Eloquent\Model;

class AirconQuotationDetail extends Model
{
    protected $table = "aircon_quotation_details";

    protected $guarded = [];

    protected $casts = [
        'is_free_test' => 'boolean',
    ];

    public $timestamps = false;
}
