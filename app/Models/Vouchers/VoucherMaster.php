<?php

namespace App\Models\Vouchers;

use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;
use App\User;

class VoucherMaster extends Model
{
    protected $table = 'voucher_masters';

    protected $guarded = [];

    public $timestamps = false;

    public function voucherDetail()
    {
        return $this->hasMany(VoucherDetail::class, 'voucher_master_id');
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id', 'vendor_id');
    }

    public function customer(){
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }
}
