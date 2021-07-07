<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\PersonalInformation;
use  App\Models\Vendors\VendorInformation;
use App\Models\Customer;

class Rating extends Model
{
    protected $table = "ratings";
    protected $guarded = [];
    public $timestamps = false;
    public function scopeFilter($query, $filters)
    {
        $filters->apply($query);
    }
    
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }
}
