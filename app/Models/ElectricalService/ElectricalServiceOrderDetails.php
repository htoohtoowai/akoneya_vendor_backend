<?php

namespace App\Models\ElectricalService;

use Illuminate\Database\Eloquent\Model;
use App\Models\Service\ServiceType;
use App\Models\Service\SubServiceCategory;
use App\Models\Building;

class ElectricalServiceOrderDetails extends Model
{
    protected $table = "electrical_service_order_details";

    protected $guarded = [];

    public $timestamps = false;

    public function electricServiceCategory()
    {
    	return $this->belongsTo(ElectricalServiceCategory::class,'electrical_service_category_id','id');
    }

    public function buildingType()
    {
    	return $this->belongsTo(Building::class,'building_type_id','id');
    }

    public function serviceType()
    {
    	return $this->belongsTo(ServiceType::class,'service_type_id','id');
    }

    public function subServiceCategory()
    {
    	return $this->belongsTo(SubServiceCategory::class,'sub_service_category_id','id');
    }

}
