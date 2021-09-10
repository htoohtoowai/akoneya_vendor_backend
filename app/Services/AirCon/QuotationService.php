<?php

namespace App\Services\AirCon;

use App\Repositories\Aircon\QuotationRepository;
use App\Exceptions\NotFoundException;
use App\Repositories\VendorServices\VendorUserRepository;
use App\Repositories\Aircon\OrderRepository;
use App\Exceptions\BadRequestException;

class QuotationService
{
    public function __construct(QuotationRepository $quotationRepository, OrderRepository $orderRepo, VendorUserRepository $vendorUserRepo)
    {
        $this->quotationRepository = $quotationRepository;
        $this->vendorUserRepo = $vendorUserRepo;
        $this->orderRepo = $orderRepo;
        $this->serviceCategoryId = config('enums.serviceCategory.aircon');
    }

    public function create($request)
    {
        if (!$this->checkOrderIsAvailable($request)) {
            throw new NotFoundException(trans('message.orderNotFound'));
        }

        if (!$this->canCreateQuotation($request)) {
            throw new NotFoundException(trans('message.cantCreateQuotation'));
        }

        foreach ($request->details as $detail) {
            if (!$this->checkServiceTypeIsAvailable($detail)) {
                throw new NotFoundException(trans('message.serviceTypeNotFound'));
            }
        }

        $this->quotationRepository->createQuotation($request);
    }

    private function checkOrderIsAvailable($request)
    {
        return $this->quotationRepository->checkOrderIsAvailable($request->id);
    }

    private function canCreateQuotation($request)
    {
        return $this->quotationRepository->quotationCanCreate($request->id);
    }

    private function checkServiceTypeIsAvailable($detail)
    {
        return $this->quotationRepository->checkServiceTypeAvailable($detail['service_type_id']);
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
}
