<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Aircon\AirconQuotationDetail;
use App\Models\HousekeepingService\HousekeepingServiceQuotationDetail;

class Quotation extends Model
{
    protected $table = "quotations";

    protected $guarded = [];


    public function quotationDetail()
    {
        return $this->hasMany(AirconQuotationDetail::class, 'quotation_id');
    }
    
    public function quotationDetailHousekeeping()
    {
        return $this->hasMany(HousekeepingServiceQuotationDetail::class, 'quotation_id');
    }
}
