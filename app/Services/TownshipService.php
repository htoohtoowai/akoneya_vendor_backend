<?php
namespace App\Services;

use App\Repositories\TownshipRepository;
use App\Exceptions\NotFoundException;

class TownshipService
{
    public function __construct(TownshipRepository $townshipoRepo)
    {
        $this->townshipoRepo = $townshipoRepo;
    }

    public function getByZoneId($zoneId)
    {
        return  $this->townshipoRepo->getByZoneId($zoneId);
    }

}