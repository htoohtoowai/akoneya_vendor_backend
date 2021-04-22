<?php
namespace App\Services\Aircon;

use App\Repositories\Aircon\AcceptedOrderRepository;
use App\Exceptions\NotFoundException;

class AcceptedOrderService
{
    public function __construct(AcceptedOrderRepository $areaRepo)
    {
        $this->areaRepo = $areaRepo;
    }

    public function getArealistByServiceIdAndAuthId($authId,$serviceId)
    {
        return $this->areaRepo->getArealistByServiceIdAndAuthId($authId,$serviceId);
    }

   

}