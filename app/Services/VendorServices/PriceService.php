<?php
namespace App\Services\VendorServices;

use App\Repositories\VendorServices\PriceRepository;
use App\Repositories\VendorServices\VendorRepository;
use App\Exceptions\NotFoundException;
use App\Exceptions\BadRequestException;

class PriceService
{
    public function __construct(PriceRepository $priceRepo, VendorRepository $vendorRepo)
    {
        $this->priceRepo = $priceRepo;
        $this->vendorRepo = $vendorRepo;
    }

    public function create($request,$serviceId)
    {
        $this->checkCategoryAndServiceId($serviceId,$request->serviceTypeId,$request->auth_user_id);
   
        return $this->priceRepo->createPrice($serviceId,$request);
    }

    public function update($serviceId, $priceId, $request)
    {
        $this->checkCategoryAndServiceId($serviceId,$request->serviceTypeId,$request->auth_user_id);
        
        return $this->priceRepo->updatePrice($serviceId,$priceId, $request);
    }

    public function deletePrice($request,$serviceId,$priceId)
    {
        $availabeService = $this->vendorRepo->checkAvailableServiceWithAuthId($serviceId,$request->auth_user_id);
        if (!$availabeService) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        return $this->priceRepo->deletePrice($request,$serviceId,$priceId);
    }

    public function checkCategoryAndServiceId($serviceId,$serviceTypeId,$auth_user_id)
    {
        $availabeService = $this->vendorRepo->checkAvailableServiceWithAuthId($serviceId,$auth_user_id);
        if (!$availabeService) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        $serviceType = $this->vendorRepo->getServiceTypeByServiceCategoryId($serviceId,$serviceTypeId);
        if (!$serviceType) {
            throw new NotFoundException(trans('message.serviceTypeNotFound'));
        }
    }

    public function getAllServicePrice($request, $categoryId, $nextId)
    {
        $servicePrices = [];
        if ($nextId != "" && $nextId != 'null') {
            $servicePrices =  $this->priceRepo->getPaginatedByCategoryId($request, $categoryId, $nextId);
        }
       
        return $servicePrices;
    }

}