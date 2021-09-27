<?php

namespace App\Models\PlumbingService;

use App\Models\Building;
use App\Models\Service\ServiceType;
use App\Models\Service\SubServiceCategory;
use Illuminate\Database\Eloquent\Model;

class SurveyInformation extends Model
{
    protected $table = "water_plumbing_survey_information";

    protected $guarded = [];

    protected $casts = [
        'is_free_test' => 'boolean',
    ];

    public $timestamps = false;


    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class, 'service_type_id', 'id');
    }

    public function serviceCategory()
    {
        return $this->belongsTo(SubServiceCategory::class, 'sub_service_category_id', 'id');
    }

    public function buildingType()
    {
        return $this->belongsTo(Building::class, 'building_type_id', 'id');
    }

}
