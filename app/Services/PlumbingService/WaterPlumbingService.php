<?php

namespace App\Services\PlumbingService;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use Illuminate\Http\Request;
use App\Repositories\PlumbingService\ServiceCategoryRepository;
use App\Repositories\PlumbingService\SubServiceCategoryRepository;
use App\Repositories\PlumbingService\ServiceTypeRepository;
use App\Repositories\PlumbingService\ServicePriceRepository;

class WaterPlumbingService
{
    public function __construct(ServiceCategoryRepository $serviceCatRepo, SubServiceCategoryRepository $subServiceCatRepo, ServiceTypeRepository $serviceTypeRepo, ServicePriceRepository $servicePriceRepo)
    {
        $this->serviceCatRepo =$serviceCatRepo;
        $this->subServiceCatRepo =$subServiceCatRepo;
        $this->serviceTypeRepo =$serviceTypeRepo;
        $this->servicePriceRepo =$servicePriceRepo;
        $this->serviceCategoryId= config('enums.serviceCategory.plumbing');
    }

    public function createPlumbingServicePrice($request)
    {
        if (!$this->serviceCatRepo->checkAvailableServiceWithAuthId($this->serviceCategoryId, $request->auth_user_id)) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
        if (!$this->subServiceCatRepo->isExistSubCategoryMatchCategory($this->serviceCategoryId, $request->subServiceCatId)) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        if (!$this->serviceTypeRepo->isExitServieTypeMathCategoryAndSubCategory($this->serviceCategoryId, $request->subServiceCatId, $request->serviceTypeId)) {
            throw new NotFoundException(trans('message.serviceTypeNotFound'));
        }
        if ($this->servicePriceRepo->isExistPriceWithServiceTypeAndAuthVendor($request->serviceTypeId, $request->auth_user_id)) {
            throw new BadRequestException(trans('message.alreadyExistServiceType'));
        }
        return $this->servicePriceRepo->createPlumbingServicePrice($this->serviceCategoryId, $request);
    }
}
