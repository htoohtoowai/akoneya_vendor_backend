<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\User;
use App\Models\Customer;

class OrderComment extends Model
{
    protected $table = "order_comments";
    protected $guarded = [];

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id', 'vendor_id');
    }

    public function customer(){
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }
}
