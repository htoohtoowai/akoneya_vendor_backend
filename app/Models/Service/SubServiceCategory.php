<?php

namespace App\Models\Service;

use Illuminate\Database\Eloquent\Model;

class SubServiceCategory extends Model
{
    protected $table = "sub_service_categories";

    protected $guarded = [];

    public $timestamps = false;


    public function serviceType()
    {
        return $this->hasMany(ServiceType::class, 'sub_service_category_id', 'id');
    }
}
