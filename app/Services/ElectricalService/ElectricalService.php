<?php

namespace App\Services\ElectricalService;

use App\Exceptions\NotFoundException;
use App\Repositories\ElectricalService\ElectricalServiceRepository;
use App\Repositories\VendorServices\VendorRepository;

class ElectricalService
{
    public function __construct(ElectricalServiceRepository $serviceRepo, VendorRepository $vendorRepo)
    {
        $this->serviceRepo = $serviceRepo;
        $this->vendorRepo = $vendorRepo;
    }

    public function getServiceTypeAndPriceWithSubserviceCategory($authUserId, $serviceCategoryId)
    {
        $electricalService = $this->serviceRepo->checkAvailableServiceWithAuthId($serviceCategoryId, $authUserId);
        if (!$electricalService) {
            throw new NotFoundException(trans('message.vendorServicePermission'));
        }
        $vendorInfo = $this->vendorRepo->getVendorInfo($electricalService->vendor_id);

        return $this->serviceRepo->getServiceTypeAndPriceWithSubserviceCategory($serviceCategoryId, $vendorInfo->is_individual, $vendorInfo->id);
    }
}
