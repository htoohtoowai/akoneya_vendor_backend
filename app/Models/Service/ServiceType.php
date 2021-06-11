<?php

namespace App\Models\Service;

use Illuminate\Database\Eloquent\Model;
use App\Models\Vouchers\VoucherDetail;

class ServiceType extends Model
{
    protected $table = "service_types";

    protected $guarded = [];

    public $timestamps = false;


    public function subServiceCategory()
    {
        return $this->belongsTo(SubServiceCategory::class, 'sub_service_category_id', 'id');
    }

    public function getPriceByServiceTypeId($serviceTypeId)
    {
        return ServicePrice::where('service_type_id', $serviceTypeId)->first()->price;
    }

    public function voucherDetail()
    {
        return $this->hasMany(VoucherDetail::class, 'id', 'service_type_id');
    }
}
