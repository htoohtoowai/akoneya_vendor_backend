<?php

namespace App\Models\Vendors;

use App\Models\Foods\FoodShop;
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

    public function foodShop()
    {
        return $this->hasOne(FoodShop::class,'vendor_id','id');
    }

}
