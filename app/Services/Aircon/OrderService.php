<?php
namespace App\Services\Aircon;

use App\Repositories\Aircon\OrderRepository;
use App\Exceptions\NotFoundException;

class OrderService
{
    public function __construct(OrderRepository $areaRepo)
    {
        $this->areaRepo = $areaRepo;
    }

    public function getArealistByServiceIdAndAuthId($authId,$serviceId)
    {
        return $this->areaRepo->getArealistByServiceIdAndAuthId($authId,$serviceId);
    }

    

}