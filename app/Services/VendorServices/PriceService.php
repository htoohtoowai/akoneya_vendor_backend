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

    public function create($request)
    {
        $this->checkValidation($request);
        $existingPrice = $this->priceRepo->checkExistingServicePrice($request->serviceCategoryId,$request->serviceTypeId,$request->auth_user_id);
        if($existingPrice){
            throw new BadRequestException(trans('message.alreadyExistServicePrice'));
        }
        return $this->priceRepo->createPrice($request);
    }

    public function update($priceId, $request)
    {
        $this->checkValidation($request);
        return $this->priceRepo->updatePrice($priceId, $request);
    }

    public function deletePrice($priceId, $request)
    {
        return $this->priceRepo->deletePrice($priceId, $request);
    }

    public function checkValidation($request)
    {
        $serviceCategory = $this->vendorRepo->getServiceCategoryID($request->serviceCategoryId);
        $serviceType = $this->vendorRepo->getServiceTypeId($request->serviceTypeId);
        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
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