<?php
namespace App\Services\VendorServices;

use App\Repositories\VendorServices\PriceRepository;
use App\Exceptions\NotFoundException;

class PriceService
{
    public function __construct(PriceRepository $priceRepo)
    {
        $this->priceRepo = $priceRepo;
    }

    public function create()
    {
        
    }

}