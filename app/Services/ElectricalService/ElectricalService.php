<?php

namespace App\Services\ElectricalService;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use Illuminate\Http\Request;
use App\Repositories\VendorServices\VendorRepository;
use App\Repositories\ElectricalService\ElectricalServiceRepository;

class ElectricalService
{
    public function __construct(ElectricalServiceRepository $serviceRepo, VendorRepository $vendorRepo)
    {
        $this->serviceRepo = $serviceRepo;
        $this->vendorRepo = $vendorRepo;
    }

    public function getSubserviceCategory($authUserId, $serviceCategoryId)
    {
        $electricalService = $this->serviceRepo->checkAvailableServiceWithAuthId($serviceCategoryId, $authUserId);
        if (!$electricalService) {
            throw new NotFoundException(trans('message.vendorServicePermission'));
        }
        $vendorInfo = $this->vendorRepo->getVendorInfo($electricalService->vendor_id);
        return $this->serviceRepo->getSubserviceCategory($serviceCategoryId, $vendorInfo->is_individual);
    }
}
