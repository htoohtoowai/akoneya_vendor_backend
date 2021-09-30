<?php

namespace App\Models\ElectricalService;

use App\Models\Service\ServiceType;
use App\Models\Service\SubServiceCategory;
use App\Models\Building;
use App\Models\ElectricalService\ElectricalServiceCategory;
use Illuminate\Database\Eloquent\Model;

class ElectricalServiceSurveyInformation extends Model
{
    protected $table = "electrical_service_survey_information";
    protected $guarded = [];
    public $timestamps = false;

    public function serviceType()
    {
    	return $this->hasOne(ServiceType::class,'id','service_type_id');
    }

    public function subServiceCategory()
    {
    	return $this->hasOne(SubServiceCategory::class,'id','sub_service_category_id');
    }

    public function buildingType()
    {
        return $this->hasOne(Building::class, 'id', 'building_type_id');
    }

    public function electricalServiceCategory()
    {
    	return $this->hasOne(ElectricalServiceCategory::class,'id','electrical_service_category_id');
    }
}
