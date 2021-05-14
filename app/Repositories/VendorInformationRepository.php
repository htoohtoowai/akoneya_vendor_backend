<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use App\Models\Vendors\VendorInformation;

class VendorInformationRepository extends BaseRepository
{
    public function __construct(VendorInformation $model)
    {
        $this->model=$model;
    }
}
