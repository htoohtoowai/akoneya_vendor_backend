<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Aircon\AirconQuotationDetail;
use App\Models\HousekeepingService\HousekeepingServiceQuotationDetail;
use App\Models\Order;
use App\Models\PlumbingService\PlumbingServiceQuotationDetail;
use App\Models\ElectricalService\ElectricalServiceQuotationDetail;

class Quotation extends Model
{
    protected $table = "quotations";

    protected $guarded = [];


    public function quotationDetail()
    {
        return $this->hasMany(AirconQuotationDetail::class, 'quotation_id');
    }

    public function plumbingQuotationDetail()
    {
        return $this->hasMany(PlumbingServiceQuotationDetail::class, 'quotation_id');
    }
    
    public function quotationDetailHousekeeping()
    {
        return $this->hasMany(HousekeepingServiceQuotationDetail::class, 'quotation_id');
    }
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }
    public function hasHistory($id)
    {
        return $this->Where('id', $id)->where('parent_quotation_id', 0)->where('status', config('enums.quotation.rejectOperator'))->first();
    }

    public function quotationDetailElectrical()
    {
        return $this->hasMany(ElectricalServiceQuotationDetail::class, 'quotation_id');
    }
}
