<?php
namespace App\Services\VendorServices;

use App\Repositories\VendorServices\VendorRepository;
use App\Repositories\VendorServices\AreaRepository;
use App\Repositories\VendorServices\PriceRepository;
use App\Exceptions\NotFoundException;

class VendorService
{
    public function __construct(VendorRepository $vendorRepo,AreaRepository $areaRepo,PriceRepository $priceRepo)
    {
        $this->vendorRepo = $vendorRepo;
        $this->areaRepo = $areaRepo;
        $this->priceRepo = $priceRepo;

    }

    public function getAllServiceCategoryList($request)
    {
        return $this->vendorRepo->getServiceCategoryList($request);
    }

    public function getSubCategoryListByCategoryId($id)
    {
        return $this->vendorRepo->getSubCategoryListByCategoryId($id);
    }

    public function getServiceTypeList($id,$request)
    {
        return $this->vendorRepo->getServiceTypeList($id,$request);
    }
    public function checkSetup($serviceCategoryId,$vendorId)
    {
        $area = $this->areaRepo->checkAreaByServiceIdAndAuthId($vendorId, $serviceCategoryId);
        $price = $this->priceRepo->checkPriceByServiceIdAndAuthId($vendorId, $serviceCategoryId);
        return [
            'serviceArea' => $area,
            'servicePrice' => $price
        ];
    }
    public function getHKServiceTypeList($id,$request)
    {
        return $this->vendorRepo->getHKServiceTypeList($id,$request);
    }
}