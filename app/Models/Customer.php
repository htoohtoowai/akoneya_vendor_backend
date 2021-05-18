<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\PersonalInformation;

class Customer extends Model
{
    protected $table = "client_users";

    protected $guarded = [];

    public function personalInfo()
    {
        return $this->hasOne(PersonalInformation::class, 'client_user_id','id');
    }

}
