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

    public function getsurveyList($request)
    {
        return $this->quotationRepository->getSurveyList($request);
    }

    public function getSurveyInformations($request)
    {
        if (!$this->checkOrderIsAvailable($request)) {
            throw new NotFoundException(trans('message.orderNotFound'));
        }

        return $this->quotationRepository->getSurveyInformations($request);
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

    public function create($request)
    {
        if (!$this->checkVendorAvaiableService($request)) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        if (!$this->checkOrderIsAvailable($request)) {
            throw new BadRequestException(trans('message.orderNotFound'));
        }

        if (!$this->checkOrderHasVendor($request)) {
            throw new BadRequestException(trans('message.vendorOrderNoPermission'));
        }


        if ($request->isRecreate == true) {
            if (!$this->canReCreateQuotation($request)) {
                throw new BadRequestException(trans('message.cantReCreateQuotation'));
            }
            
            if ($this->hasAlreadyRecreating($request) === true) {
                throw new BadRequestException(trans('message.quotationAlreadyCreating'));
            }
        } else {
            if (!$this->canCreateQuotation($request)) {
                throw new BadRequestException(trans('message.cantCreateQuotation'));
            }
            
            if (!$this->checkQuotationIsDuplicate($request)) {
                throw new BadRequestException(trans('message.duplicateQuotation'));
            }
        }

        foreach ($request->details as $detail) {
            if (!$this->checkServiceTypeIsAvailable($detail)) {
                throw new NotFoundException(trans('message.serviceTypeNotFound'));
            }
        }

        $this->quotationRepository->createQuotation($request);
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

    public function acceptQuotation($request)
    {
        if (!$this->isQuotationExist($request)) {
            throw new NotFoundException(trans('message.quotationNotFound'));
        }

        if ($this->isQuotationAlreadyConfirmed($request)) {
            throw new NotFoundException(trans('message.quotationAlreadyConfirmed'));
        }

        $this->quotationRepository->acceptQuotation($request);
    }

    public function orderConfirm($request)
    {
        
        $order = $this->orderRepo->getById($request->orderId);

        if (!$this->checkOrderHasVendor($request)) {
            throw new BadRequestException(trans('message.vendorOrderNoPermission'));
        }

        if ($order->survey_status == 0) {
            if (!$this->checkOrderCanConfirm($request, false)) {
                throw new NotFoundException(trans('message.orderNotFound'));
            }
        } else {
            if (!$this->checkAcceptedQuotationExist($request)) {
                throw new NotFoundException(trans('message.quotationNotFound'));
            }

            if (!$this->checkOrderCanConfirm($request, true)) {
                throw new NotFoundException(trans('message.orderNotFound'));
            }
        }

        if ($this->transactionExists($request)) {
            throw new NotFoundException(trans('message.orderExist'));
        }

        return $this->quotationRepository->orderConfirm($request);
    }


    // Validators
    private function checkVendorAvaiableService($request)
    {
        return $this->quotationRepository->checkVendorAvaiableService($request);
    }

    private function checkOrderIsAvailable($request)
    {
        return $this->quotationRepository->checkOrderIsAvailable($request);
    }

    private function checkOrderHasVendor($request)
    {
        return $this->quotationRepository->checkOrderHasVendor($request);
    }

    private function canCreateQuotation($request)
    {
        return $this->quotationRepository->quotationCanCreate($request->id);
    }

    private function canReCreateQuotation($request)
    {
        return $this->quotationRepository->canReCreateQuotation($request);
    }

    private function hasAlreadyRecreating($request)
    {
        return $this->quotationRepository->hasAlreadyRecreating($request);
    }

    private function checkQuotationIsDuplicate($request)
    {
        return $this->quotationRepository->checkQuotationIsDuplicate($request);
    }

    private function checkServiceTypeIsAvailable($detail)
    {
        return $this->quotationRepository->checkServiceTypeAvailable($detail['serviceTypeId']);
    }

    private function isQuotationExist($request)
    {
        return $this->quotationRepository->isQuotationExist($request);
    }

    private function isQuotationAlreadyConfirmed($request)
    {
        return $this->quotationRepository->isQuotationAlreadyConfirmed($request);
    }

    private function checkAcceptedQuotationExist($request)
    {
        return $this->quotationRepository->checkAcceptedQuotationExist($request);
    }

    private function checkOrderCanConfirm($request, $isSurvey)
    {
        return $this->quotationRepository->checkOrderCanConfirm($request, $isSurvey);
    }

    private function transactionExists($request)
    {
        return $this->quotationRepository->transactionExists($request);
    }
}
