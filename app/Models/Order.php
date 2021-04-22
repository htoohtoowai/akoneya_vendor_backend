<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Aircon\AirconOrderDetail;

class Order extends Model
{
    protected $table = "orders";

    protected $guarded = [];

    public function township()
    {
        return $this->belongsTo(Township::class, 'township_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(PersonalInformation::class, 'customer_id', 'client_user_id');
    }

    public function airConServiceOrderDetails()
    {
        return $this->hasMany(AirconOrderDetail::class, 'order_id');
    }

    public function vendorInfomation()
    {
        return $this->belongsTo(VendorInformation::class, 'vendor_id', 'id');
    }
}
