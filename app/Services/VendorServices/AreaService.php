<?php
namespace App\Services\VendorServices;

use App\Repositories\VendorServices\AreaRepository;
use App\Exceptions\NotFoundException;

class AreaService
{
    public function __construct(AreaRepository $areaRepo)
    {
        $this->areaRepo = $areaRepo;
    }

    public function getArealistByServiceIdAndAuthId($authId,$serviceId)
    {
        return $this->areaRepo->getArealistByServiceIdAndAuthId($authId,$serviceId);
    }

    public function addArea($request)
    {
        return  $this->areaRepo->addArea($request);
    }

    public function updateArea($request, $id)
    {
        return  $this->areaRepo->updateArea($request, $id);
    }

    public function deleteArea($id)
    {
        return  $this->areaRepo->deleteArea($id);

    }

}