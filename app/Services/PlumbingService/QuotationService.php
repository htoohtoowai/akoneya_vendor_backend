<?php

namespace App\Services\PlumbingService;

use App\Repositories\PlumbingService\QuotationRepository;
use App\Exceptions\NotFoundException;
use App\Repositories\VendorServices\VendorUserRepository;
use App\Repositories\PlumbingService\OrderRepository;
use App\Exceptions\BadRequestException;

class QuotationService
{
    public function __construct(QuotationRepository $quotationRepository, OrderRepository $orderRepo, VendorUserRepository $vendorUserRepo)
    {
        $this->quotationRepository = $quotationRepository;
        $this->vendorUserRepo = $vendorUserRepo;
        $this->orderRepo = $orderRepo;
        $this->serviceCategoryId = config('enums.serviceCategory.plumbing');
    }

    public function create($request)
    {
        if (!$this->checkOrderIsAvailable($request)) {
            throw new NotFoundException(trans('message.orderNotFound'));
        }

        if (!$this->checkOrderHasVendor($request)) {
            throw new NotFoundException(trans('message.vendorOrderNoPermission'));
        }

        if (!$this->canCreateQuotation($request)) {
            throw new NotFoundException(trans('message.cantCreateQuotation'));
        }

        if ($request->isRecreate == true) {
            if (!$this->canReCreateQuotation($request)) {
                throw new NotFoundException(trans('message.cantReCreateQuotation'));
            }

            if ($this->hasAlreadyRecreating($request) === true) {
                throw new NotFoundException(trans('message.quotationAlreadyCreating'));
            }
        }

        foreach ($request->details as $detail) {
            if (!$this->checkServiceTypeIsAvailable($detail)) {
                throw new NotFoundException(trans('message.serviceTypeNotFound'));
            }

            if (!$this->checkSubServiceCategoryIsAvaiable($detail)) {
                throw new NotFoundException(trans('message.subServiceCategoryNotFound'));
            }
        }

        $this->quotationRepository->createQuotation($request);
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
        if (!$this->checkAcceptedQuotationExist($request)) {
            throw new NotFoundException(trans('message.quotationNotFound'));
        }

        $order = $this->orderRepo->getById($request->orderId);

        if ($order->survey_status == 0) {
            if (!$this->checkOrderCanConfirm($request, false)) {
                throw new NotFoundException(trans('message.orderNotFound'));
            }
        } else {
            if (!$this->checkOrderCanConfirm($request, true)) {
                throw new NotFoundException(trans('message.orderNotFound'));
            }
        }

        if ($this->transactionExists($request)) {
            throw new NotFoundException(trans('message.orderExist'));
        }

        return $this->quotationRepository->orderConfirm($request);
    }

    public function getSurveyInformations($request)
    {
        if (!$this->checkOrderIsAvailable($request)) {
            throw new NotFoundException(trans('message.orderNotFound'));
        }

        return $this->quotationRepository->getSurveyInformations($request);
    }

    public function getQuotationList($authId)
    {
        if (!$this->vendorUserRepo->getById($authId)) {
            throw new BadRequestException(trans('message.notFoundMsg'));
        }
        if (!$this->quotationRepository->checkAvailableServiceWithAuthId($this->serviceCategoryId, $authId)) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
        return $this->quotationRepository->getQuotationList($authId);
    }

    public function getQuotationHistory($request)
    {
        if (!$this->vendorUserRepo->getById($request->auth_user_id)) {
            throw new BadRequestException(trans('message.notFoundMsg'));
        }
        if (!$this->quotationRepository->checkAvailableServiceWithAuthId($this->serviceCategoryId, $request->auth_user_id)) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
        return $this->quotationRepository->getQuotationHistory($request);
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
        if (!$this->orderRepo->checkAvailableOrderVendorWithAuthId($authId, $id)) {
            throw new BadRequestException(trans('message.vendorOrderPermission'));
        }
        return $this->quotationRepository->getQuotationListByOrderId($id);
    }

    public function getsurveyList($request)
    {
        return $this->quotationRepository->getSurveyList($request);
    }

    // Validators
    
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

    private function isQuotationExist($request)
    {
        return $this->quotationRepository->isQuotationExist($request);
    }

    private function isQuotationAlreadyConfirmed($request)
    {
        return $this->quotationRepository->isQuotationAlreadyConfirmed($request);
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

    private function checkSubServiceCategoryIsAvaiable($detail)
    {
        return $this->quotationRepository->checkSubServiceCategoryIsAvaiable($detail['subServiceCatId']);
    }

    private function checkServiceTypeIsAvailable($detail)
    {
        return $this->quotationRepository->checkServiceTypeAvailable($detail['serviceTypeId']);
    }
}
