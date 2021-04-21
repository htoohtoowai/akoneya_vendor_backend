<?php
namespace App\Services\VendorServices;

use App\Repositories\VendorServices\VendorRepository;
use App\Exceptions\NotFoundException;

class VendorService
{
    public function __construct(VendorRepository $vendorRepo)
    {
        $this->vendorRepo = $vendorRepo;
    }

    public function getAllServiceCategoryList($request)
    {
        return $this->vendorRepo->getServiceCategoryList($request);
    }

    public function getServiceTypeList($id)
    {
        return $this->vendorRepo->getServiceTypeList($id);
    }
}