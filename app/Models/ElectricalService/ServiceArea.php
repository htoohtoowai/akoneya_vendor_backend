<?php

namespace App\Models\ElectricalService;

use Illuminate\Database\Eloquent\Model;
use App\Models\Township;
use App\Models\Vendors\VendorInformation;
use App\Models\Service\ServiceCategory;

class ServiceArea extends Model
{
    protected $table = "service_areas";

    protected $guarded = [];

    public $timestamps = false;

    public function township()
    {
        return $this->belongsTo(Township::class, 'township_id', 'id');
    }

    public function vendor()
    {
        return $this->belongsTo(VendorInformation::class, 'vendor_id', 'id');
    }

    public function serviceCategory()
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id', 'id');
    }
}
