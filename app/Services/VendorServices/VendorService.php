<?php

namespace App\Services\VendorServices;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Repositories\VendorServices\AreaRepository;
use App\Repositories\VendorServices\PriceRepository;
use App\Repositories\VendorServices\ServiceTypeRepository;
use App\Repositories\VendorServices\VendorRepository;

class VendorService
{
    public function __construct(VendorRepository $vendorRepo, AreaRepository $areaRepo, PriceRepository $priceRepo, ServiceTypeRepository $serviceTypeRepo)
    {
        $this->vendorRepo = $vendorRepo;
        $this->areaRepo = $areaRepo;
        $this->priceRepo = $priceRepo;
        $this->serviceTypeRepo = $serviceTypeRepo;
    }

    public function getAllServiceCategoryList($request)
    {
        return $this->vendorRepo->getServiceCategoryList($request);
    }

    public function getSubCategoryListByCategoryId($id)
    {
        return $this->vendorRepo->getSubCategoryListByCategoryId($id);
    }

    public function getServiceTypeList($id, $request)
    {
        return $this->vendorRepo->getServiceTypeList($id, $request);
    }

    public function checkSetup($serviceCategoryId, $request)
    {
        $vendorId = $this->vendorRepo->getUserInfo($request->auth_user_id)->vendor_id;

        $area = $this->areaRepo->checkAreaByServiceIdAndAuthId($vendorId, $serviceCategoryId);
        $price = $this->priceRepo->checkPriceByServiceIdAndAuthId($vendorId, $serviceCategoryId);

        return [
            'serviceArea' => $area,
            'servicePrice' => $price,
        ];
    }

    public function getHKServiceTypeList($id, $request)
    {
        return $this->vendorRepo->getHKServiceTypeList($id, $request);
    }

    public function getHKCompanyServiceTypeList($request)
    {
        return $this->vendorRepo->getHKCompanyServiceTypeList($request);
    }

    public function createHKCompanyServiceType($request)
    {
        return $this->vendorRepo->createHKCompanyServiceType($request);
    }

    public function updateHKCompanyServiceType($serviceTypeId, $request)
    {
        return $this->vendorRepo->updateHKCompanyServiceType($serviceTypeId, $request);
    }

    public function deleteHKCompanyServiceType($id, $request)
    {
        $gerServiceType = $this->vendorRepo->getServiceTypeFromHkOrderDetail($id);

        if ($gerServiceType) {
            throw new BadRequestException(trans('message.alreadyUsedServiceType'));
        }

        return $this->vendorRepo->deleteHKCompanyServiceType($id, $request);
    }

    public function getSubServiceCategoryWithServiceTypeAndPrice($serviceCategoryid, $authUserId)
    {
        $vendor = $this->vendorRepo->checkAvailableServiceWithAuthId($serviceCategoryid, $authUserId);
        if (!$vendor) {
            throw new NotFoundException(trans('message.vendorServicePermission'));
        }
        $subServiceCategories = $this->vendorRepo->getSubCategoryListByCategoryId($serviceCategoryid);
        foreach ($subServiceCategories as $subServiceCategory) {
            $subServiceCategory['serviceType'] = $this->serviceTypeRepo->getServiceTypeWithPriceBySubserviceCategoryId($serviceCategoryid, $subServiceCategory->id, $vendor->vendor_id);
        }

        return $subServiceCategories;
    }
}
