<?php

namespace App\Services\PlumbingService;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Repositories\PlumbingService\ServiceCategoryRepository;
use App\Repositories\PlumbingService\ServicePriceRepository;
use App\Repositories\PlumbingService\ServiceTypeRepository;
use App\Repositories\PlumbingService\SubServiceCategoryRepository;

class WaterPlumbingService
{
    public function __construct(ServiceCategoryRepository $serviceCatRepo, SubServiceCategoryRepository $subServiceCatRepo, ServiceTypeRepository $serviceTypeRepo, ServicePriceRepository $servicePriceRepo)
    {
        $this->serviceCatRepo = $serviceCatRepo;
        $this->subServiceCatRepo = $subServiceCatRepo;
        $this->serviceTypeRepo = $serviceTypeRepo;
        $this->servicePriceRepo = $servicePriceRepo;
        $this->serviceCategoryId = config('enums.serviceCategory.plumbing');
    }

    public function createPlumbingServicePrice($request)
    {
        if (!$this->serviceCatRepo->checkAvailableServiceWithAuthId($this->serviceCategoryId, $request->auth_user_id)) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
        if (!$this->subServiceCatRepo->getSubServiceByIdAndCategoryId($this->serviceCategoryId, $request->subServiceCategoryId)) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        if (!$this->serviceTypeRepo->getServiceTypeByCategoryAndSubService($this->serviceCategoryId, $request->subServiceCategoryId, $request->serviceTypeId)) {
            throw new NotFoundException(trans('message.serviceTypeNotFound'));
        }
        if ($this->servicePriceRepo->isExistPriceWithServiceTypeAndAuthVendor($request->serviceTypeId, $request->auth_user_id)) {
            throw new BadRequestException(trans('message.alreadyExistServicePrice'));
        }

        return $this->servicePriceRepo->createPlumbingServicePrice($this->serviceCategoryId, $request);
    }

    public function getAllServicePrice($request, $nextId)
    {
        return $this->servicePriceRepo->getServicePricePaginatedByCategoryId($request, $nextId, $this->serviceCategoryId);
    }

    public function updateServicePrice($request, $id)
    {
        $availableVendor = $this->serviceCatRepo->checkAvailableServiceWithAuthId($this->serviceCategoryId, $request->auth_user_id);

        if (!$this->servicePriceRepo->getBypostIdAndAuthId($id, $availableVendor->vendor_id)) {
            throw new NotFoundException(trans('message.servicePricenotFoundMsg'));
        }

        if (!$availableVendor) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        if (!$this->subServiceCatRepo->getSubServiceByIdAndCategoryId($this->serviceCategoryId, $request->subServiceCategoryId)) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        if (!$this->serviceTypeRepo->getServiceTypeByCategoryAndSubService($this->serviceCategoryId, $request->subServiceCategoryId, $request->serviceTypeId)) {
            throw new NotFoundException(trans('message.serviceTypeNotFound'));
        }

        $this->servicePriceRepo->update(['service_category_id' => $this->serviceCategoryId, 'service_type_id' => $request->serviceTypeId, 'price' => $request->price], $id);

        return $this->servicePriceRepo->getById($id);
    }

    public function deleteServicePrice($request, $id)
    {
        $availableVendor = $this->serviceCatRepo->checkAvailableServiceWithAuthId($this->serviceCategoryId, $request->auth_user_id);
        if (!$this->servicePriceRepo->getBypostIdAndAuthId($id, $availableVendor->vendor_id)) {
            throw new NotFoundException(trans('message.servicePricenotFoundMsg'));
        }
        if (!$availableVendor) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        return $this->servicePriceRepo->delete($id);
    }
}
