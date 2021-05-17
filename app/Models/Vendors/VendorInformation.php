<?php

namespace App\Models\Vendors;

use Illuminate\Database\Eloquent\Model;

class VendorInformation extends Model
{
    protected $table = "vendor_informations";
    protected $guarded = [];
    public $timestamps = false;

    public function vendorUsers()
    {
        return $this->hasMany(VendorUser::class, 'vendor_id');
    }

}
