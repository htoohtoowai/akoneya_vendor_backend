<?php

namespace App\Models\Vendors;

use Illuminate\Database\Eloquent\Model;
use App\Models\Service\serviceCategory;
class VendorAvaliableService extends Model
{
    protected $table = "vendor_avaliable_services";
    protected $guarded = [];

    public $timestamps = false;

    public function serviceCategory()
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id', 'id');
    }
}
