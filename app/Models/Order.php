<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Township;
use App\Models\Customer;

class Order extends Model
{
    protected $table = "orders";

    protected $guarded = [];

    public function scopeFilter($query, $filters)
    {
        $filters->apply($query);
    }

    public function township()
    {
        return $this->belongsTo(Township::class, 'township_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

}
