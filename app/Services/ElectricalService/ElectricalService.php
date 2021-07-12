<?php

namespace App\Services\ElectricalService;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use Illuminate\Http\Request;
use App\Repositories\VendorServices\VendorRepository;
use App\Repositories\ElectricalService\ElectricalServiceRepository;

class ElectricalService 
{
    public function __construct(ElectricalServiceRepository $serviceRepo,VendorRepository $vendorRepo)
    {
        $this->serviceRepo = $serviceRepo;
        $this->vendorRepo = $vendorRepo;
    }

    public function getSubserviceCategory($authUserId, $serviceCategoryId)
    {
        $electricalService = $this->serviceRepo->checkAvailableServiceWithAuthId($serviceCategoryId, $authUserId);
        if(!$electricalService) {
            throw new NotFoundException(trans('message.vendorServicePermission'));
        }
        $vendorInfo = $this->vendorRepo->getVendorInfo($electricalService->vendor_id);
        return $this->serviceRepo->getSubserviceCategory($serviceCategoryId, $vendorInfo->is_individual);
    }

    public function getServiceType($authUserId, $subserviceCatId, $serviceCategoryId)
    {
        $electricalService = $this->serviceRepo->checkAvailableServiceWithAuthId($serviceCategoryId, $authUserId);
        if(!$electricalService) {
            throw new NotFoundException(trans('message.vendorServicePermission'));
        }
        $vendorInfo = $this->vendorRepo->getVendorInfo($electricalService->vendor_id);
        $subserviceCategory = $this->serviceRepo->checkSubsubserviceCategory($subserviceCatId, $serviceCategoryId, $vendorInfo->is_individual);
        if (!$subserviceCategory) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return $this->serviceRepo->getServiceType($serviceCategoryId, $subserviceCategory->id);
    }
}