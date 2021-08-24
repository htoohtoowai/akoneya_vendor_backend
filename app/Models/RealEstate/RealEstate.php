<?php

namespace App\Models\RealEstate;

use Illuminate\Database\Eloquent\Model;
use App\Models\Township;
use App\PersonalInformation;

class RealEstate extends Model
{
    protected $table = "real_estates";

    protected $guarded = [];
    protected $casts = [
        'price' => 'double',
        'bedroom' => 'integer',
        'bathroom' => 'integer',
        'floor' => 'integer',
        'total_floor' => 'integer',
        'width' => 'integer',
        'length' => 'integer',
        'square_feet' => 'double',
    ];

    public function scopeFilter($query, $filters)
    {
        $filters->apply($query);
    }

    public function buldingType()
    {
        return $this->belongsTo(BuildingType::class, 'building_type_id', 'id');
    }
    
    public function township()
    {
        return $this->belongsTo(Township::class, 'township_id', 'id');
    }

    public function media()
    {
        return $this->hasMany(RealEstateMedia::class, 'real_estate_id', 'id');
    }

    public function savedPosts()
    {
        return $this->hasMany(RealEstateSavedPosts::class, 'real_estate_id', 'id');
    }

    public function isSavedPostByClientUserId($clientUserId)
    {
        return $this->savedPosts()->where('client_user_id', $clientUserId)->first() != null;
    }

    public function userInfo($clientUserId)
    {
        return PersonalInformation::select('client_user_id','name','image')->where('client_user_id',$clientUserId)->first();
    }
}
