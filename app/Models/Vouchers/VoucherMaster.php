<?php

namespace App\Models\Vouchers;

use Illuminate\Database\Eloquent\Model;

class VoucherMaster extends Model
{
    protected $table = 'voucher_masters';

    protected $guarded = [];

    public $timestamps = false;
}
