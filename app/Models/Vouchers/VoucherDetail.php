<?php

namespace App\Models\Vouchers;

use Illuminate\Database\Eloquent\Model;
use App\Models\Service\ServiceType;

class VoucherDetail extends Model
{
    protected $table = 'voucher_details';

    protected $guarded = [];

    public $timestamps = false;

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class, 'service_type_id', 'id');
    }
}
