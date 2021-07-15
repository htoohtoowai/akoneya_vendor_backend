<?php
namespace App\Services\ElectricalService;

use App\Repositories\ElectricalService\PriceRepository;
use App\Exceptions\NotFoundException;
use App\Exceptions\BadRequestException;

class PriceService
{
    public function __construct(PriceRepository $priceRepo)
    {
        $this->priceRepo = $priceRepo;
        $this->electricalServiceCategoryId = config('enums.serviceCategory.electrical');
    }

    public function create($request, $serviceCategoryId, $serviceTypeId)
    {
        $this->checkServiceCategoryId($serviceCategoryId, $serviceTypeId, $request->auth_user_id);
        return $this->priceRepo->createPrice($request, $serviceTypeId, $request->auth_user_id);
    }

    public function update($priceId, $request, $serviceCategoryId, $serviceTypeId)
    {
        $this->checkServiceCategoryIdUpdate($serviceCategoryId, $serviceTypeId, $request->auth_user_id, $priceId);
        
        return $this->priceRepo->updatePrice($priceId, $request, $serviceTypeId);
    }

    public function deletePrice($request, $priceId)
    {
        if (!$this->priceRepo->checkAvailablePrice($request, $priceId)) {
            throw new BadRequestException(trans('message.servicePricenotFoundMsg'));
        }
        if (!$this->priceRepo->isAuthCategoryWithServicePrice($request, $priceId)
        ) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }

        return $this->priceRepo->deletePrice($priceId);
    }

    public function checkServiceCategoryId($serviceCategoryId, $serviceTypeId, $auth_user_id)
    {
        $avaService = $this->priceRepo->checkAvailableServiceWithAuthId($this->electricalServiceCategoryId, $auth_user_id);
        if (!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        $availabeServiceCategory = $this->priceRepo->checkAvailableServiceCategoryId($serviceCategoryId, $auth_user_id);
        if (!$availabeServiceCategory) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }

        $vendorType = $this->priceRepo->checkVendorType($auth_user_id);
        if ($vendorType == null) {
            if ($availabeServiceCategory->is_individual == 1) {
                throw new NotFoundException(trans('message.serviceCategoryNotFound'));
            }
        } else {
            if ($availabeServiceCategory->is_individual == null) {
                throw new NotFoundException(trans('message.serviceCategoryNotFound'));
            }
        }

        $availabeServiceType = $this->priceRepo->checkAvailableServiceTypeWithServiceCategory($serviceCategoryId, $serviceTypeId);
        if (!$availabeServiceType) {
            throw new NotFoundException(trans('message.serviceTypeNotFound'));
        }

        $servicePrice = $this->priceRepo->checkServicePrice($serviceTypeId, $auth_user_id);
        if ($servicePrice) {
            throw new BadRequestException(trans('message.alreadyExistServicePrice'));
        }
    }

    public function checkServiceCategoryIdUpdate($serviceCategoryId, $serviceTypeId, $auth_user_id, $priceId)
    {
        $avaService = $this->priceRepo->checkAvailableServiceWithAuthId($this->electricalServiceCategoryId, $auth_user_id);
        if (!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
        
        $availabeServiceCategory = $this->priceRepo->checkAvailableServiceCategoryId($serviceCategoryId, $auth_user_id);
        if (!$availabeServiceCategory) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }

        $vendorType = $this->priceRepo->checkVendorType($auth_user_id);
        if ($vendorType == null) {
            if ($availabeServiceCategory->is_individual == 1) {
                throw new NotFoundException(trans('message.serviceCategoryNotFound'));
            }
        } else {
            if ($availabeServiceCategory->is_individual == null) {
                throw new NotFoundException(trans('message.serviceCategoryNotFound'));
            }
        }

        $availabeServiceType = $this->priceRepo->checkAvailableServiceTypeWithServiceCategory($serviceCategoryId, $serviceTypeId);
        if (!$availabeServiceType) {
            throw new NotFoundException(trans('message.serviceTypeNotFound'));
        }

        $servicePrice = $this->priceRepo->checkServicePriceWithId($serviceTypeId, $auth_user_id, $priceId);
        if (!$servicePrice) {
            throw new BadRequestException(trans('message.servicePricenotFoundMsg'));
        }
    }

    public function getAllServicePrice($request, $nextId)
    {
        $servicePrices = [];
        if ($nextId != "" && $nextId != 'null') {
            $servicePrices =  $this->priceRepo->getPaginatedByCategoryId($request, $nextId);
        }
       
        return $servicePrices;
    }
}
