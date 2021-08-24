<?php

namespace App\Models\RealEstate;

use Illuminate\Database\Eloquent\Model;

class BuildingType extends Model
{
    protected $table = "building_types";

    protected $guarded = [];
    
    public $timestamps = false;
}
