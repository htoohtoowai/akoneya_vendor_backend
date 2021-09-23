<?php

namespace App\Models\PlumbingService;

use Illuminate\Database\Eloquent\Model;

class SurveyInformation extends Model
{
    protected $table = "plumbing_survey_information";

    protected $guarded = [];

    protected $casts = [
        'is_free_test' => 'boolean',
    ];

    public $timestamps = false;


    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class, 'service_type_id', 'id');
    }

}
