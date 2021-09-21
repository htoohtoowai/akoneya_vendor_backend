<?php

namespace App\Services\HouseKeeping;

use App\Repositories\HouseKeeping\QuotationRepository;
use App\Exceptions\NotFoundException;
use App\Repositories\VendorServices\VendorUserRepository;
use App\Repositories\HouseKeeping\OrderRepository;
use App\Exceptions\BadRequestException;

class QuotationService
{
    public function __construct(QuotationRepository $quotationRepository, OrderRepository $orderRepo, VendorUserRepository $vendorUserRepo)
    {
        $this->quotationRepository = $quotationRepository;
        $this->vendorUserRepo = $vendorUserRepo;
        $this->orderRepo = $orderRepo;
        $this->serviceCategoryId = config('enums.serviceCategory.housekeeping');
    }

  
    public function getList($authId)
    {
        if (!$this->vendorUserRepo->getById($authId)) {
            throw new BadRequestException(trans('message.notFoundMsg'));
        }
        if (!$this->quotationRepository->checkAvailableServiceWithAuthId($this->serviceCategoryId, $authId)) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
       
        return $this->quotationRepository->getList($authId);
    }
    public function detail($authId, $id)
    {
        if (!$this->vendorUserRepo->getById($authId)) {
            throw new BadRequestException(trans('message.notFoundMsg'));
        }
        if (!$this->quotationRepository->checkAvailableServiceWithAuthId($this->serviceCategoryId, $authId)) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
        $quotation = $this->quotationRepository->getById($id);
        if (!$quotation) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        if (!$this->quotationRepository->checkAvailableQuotationWithAuthId($authId, $id)) {
            throw new BadRequestException(trans('message.vendorQuotationPermission'));
        }
        return $quotation;
    }


    public function getQuotationListByOrderId($authId, $id)
    {
        if (!$this->vendorUserRepo->getById($authId)) {
            throw new BadRequestException(trans('message.notFoundMsg'));
        }
        if (!$this->quotationRepository->checkAvailableServiceWithAuthId($this->serviceCategoryId, $authId)) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
        if (!$this->orderRepo->getById($id)) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        if (!$this->orderRepo->checkAvailableOrderWithAuthId($authId, $id)) {
            throw new BadRequestException(trans('message.vendorOrderPermission'));
        }
        return $this->quotationRepository->getQuotationListByOrderId($id);
    }
}
