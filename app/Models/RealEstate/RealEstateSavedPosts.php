<?php

namespace App\Models\RealEstate;

use Illuminate\Database\Eloquent\Model;

class RealEstateSavedPosts extends Model
{
    protected $table = "real_estate_saved_posts";

    protected $guarded = [];

    public $timestamps = false;

    public function realEstate()
    {
        return $this->belongsTo(RealEstate::class, 'real_estate_id', 'id');
    }
}
