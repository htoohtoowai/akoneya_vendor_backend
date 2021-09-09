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

  
    public function getList($authId, $id)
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
