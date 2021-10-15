<?php

namespace App\Services\AirCon;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Models\Customer;
use App\Repositories\Aircon\OrderRepository;
use App\Repositories\CustomerRepository;
use App\Repositories\PointSettingRepository;
use App\Repositories\TransactionRepository;
use App\Services\RewardPointHistoryService;
use App\Services\ExperiencePointHistoryService;
use App\Repositories\VendorServices\VendorRepository;
use App\Repositories\VendorServices\VendorUserRepository;
use App\Repositories\Voucher\VoucherRepository;

class OrderService
{
    public function __construct(RewardPointHistoryService $pointHistoryService, OrderRepository $orderRepo, VendorRepository $vendorRepo, Customer $customerModel, VendorUserRepository $vendorUserRepo, TransactionRepository $transactionRepo, PointSettingRepository $pointSettingRepo, CustomerRepository $customerRepo, VoucherRepository $voucherRepo, ExperiencePointHistoryService $expPointHistoryService)
    {
        $this->orderRepo = $orderRepo;
        $this->vendorRepo = $vendorRepo;
        $this->vendorUserRepo = $vendorUserRepo;
        $this->pointSettingRepo = $pointSettingRepo;
        $this->customerRepo = $customerRepo;
        $this->transactionRepo = $transactionRepo;
        $this->houseKeepingId = config('enums.houseKeepingId');
        $this->voucherRepo = $voucherRepo;
        $this->pointHistoryService = $pointHistoryService;
        $this->expPointHistoryService = $expPointHistoryService;
    }

    public function getAirConOrderLists($filter, $request)
    {
        return $this->orderRepo->getAirconOrderListByAuthId($filter, $request);
    }

    public function orderDetail($id, $authUserId)
    {
        $order = $this->orderRepo->getPendingOrderById($id);
        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $vendorId = $this->orderRepo->getUserInfo($authUserId)->vendor_id;
        if ($order->survey_status == config('enums.survey.notSurvey')) {
            $area = $this->orderRepo->getAreaByOrderId($order, $vendorId);
            if (!$area) {
                throw new NotFoundException(trans('message.areaNotFoundMsg'));
            }
        }

        if ($order->vendor_id != 0) {
            if ($order->vendor_id != $vendorId) {
                throw new BadRequestException(trans('message.notFoundMsg'));
            }
        }

        return $order;
    }

    public function orderConfirm($request,$serviceCategoryId)
    {
        $this->checkValidation($request,$serviceCategoryId);
        $serviceCategory = $this->vendorRepo->getServiceCategoryID($serviceCategoryId);

        return $this->orderRepo->orderConfirm($request, $serviceCategory->id);
    }

    public function checkValidation($request,$serviceCategoryId)
    {
        $serviceCategory = $this->vendorRepo->getServiceCategoryID(config("enums.serviceCategory.aircon"));
        $order = $this->orderRepo->getById($request->orderId);

        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        if (!$order) {
            throw new NotFoundException(trans('message.orderIdNotFound'));
        }

        if ($serviceCategoryId == $this->houseKeepingId && !$order->is_individual) {
            $validator = validator(request()->all(), [
                'arrivalTime' => 'required',
            ]);

            if ($validator->fails()) {
                throw new NotFoundException(config('message.arrivalTimeRequired'));
            }
        } else {
            $validator = validator(request()->all(), [
                'estDuration' => 'required',
            ]);

            if ($validator->fails()) {
                throw new NotFoundException(config('message.estDurationRequired'));
            }
        }
    }

    public function airConServiceOrderDone($serviceCategoryId, $request)
    {
        $vendorUser = $this->vendorUserRepo->getById($request->auth_user_id);

        if (!$vendorUser) {
            throw new BadRequestException(trans('message.notFoundMsg'));
        }

        $order = $this->orderRepo->getInprogressOrderData($serviceCategoryId, $request->orderId, $vendorUser->vendor_id);

        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $getTransaction = $this->transactionRepo->getTransactionData($request->orderId, $serviceCategoryId, $vendorUser->vendor_id);

        if (!$getTransaction) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $pointSetting = $this->pointSettingRepo->getPointSetting($serviceCategoryId);

        if ($pointSetting) {
            if ($pointSetting->calculate_customer_point == config('enums.enableCalculatePoint')) {
                $this->orderRepo->updateRewardPointToOrder($order, $pointSetting->customer_point);
                $this->customerRepo->updatePointToCustomer($order->customer_id, $pointSetting->customer_point);
            }
            if ($pointSetting->calculate_vendor_point == config('enums.enableCalculatePoint')) {
                $this->vendorUserRepo->updatePointToVendor($order->vendor_id, $pointSetting->vendor_point);
            }
        }

        $this->orderRepo->doneOrder($order, $getTransaction, $request->auth_user_id);
        
        $this->voucherRepo->storeVoucher($request, $order);
    
        $rewardPointHistory =$this->pointHistoryService->storeRewardPointHistory($serviceCategoryId, $order->customer_id);

        $expPointHistory = $this->expPointHistoryService->storeRewardExperiencePointHistory($serviceCategoryId, $order);

        $this->customerRepo->updateRewardPointAndLevel($expPointHistory, $rewardPointHistory);
    }

    public function doneOrder($serviceCategoryId, $orderId, $request)
    {
        $vendorUser = $this->vendorUserRepo->getById($request->auth_user_id);

        if (!$vendorUser) {
            throw new BadRequestException(trans('message.notFoundMsg'));
        }
        $order = $this->orderRepo->getInprogressOrderData($serviceCategoryId, $request->orderId, $vendorUser->vendor_id);

        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $getTransaction = $this->transactionRepo->getTransactionData($request->orderId, $serviceCategoryId, $vendorUser->vendor_id);
        if (!$getTransaction) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $pointSetting = $this->pointSettingRepo->getPointSetting($serviceCategoryId);

        if ($pointSetting) {
            if ($pointSetting->calculate_customer_point == config('enums.enableCalculatePoint')) {
                $this->orderRepo->updateRewardPointToOrder($order, $pointSetting->customer_point);
                $this->customerRepo->updatePointToCustomer($order->customer_id, $pointSetting->customer_point);
            }
            if ($pointSetting->calculate_vendor_point == config('enums.enableCalculatePoint')) {
                $this->vendorUserRepo->updatePointToVendor($order->vendor_id, $pointSetting->vendor_point);
            }
        }

        $this->orderRepo->doneOrder($order, $getTransaction, $request->auth_user_id);
    }

    public function cancelOrder($serviceCategoryId, $orderId, $request)
    {
        return $this->orderRepo->cancelOrder($serviceCategoryId, $orderId, $request);
    }

    public function updateTransaction($request)
    {
        $this->checkValidation($request,config("enums.serviceCategory.aircon"));

        return $this->orderRepo->updateTransaction($request);
    }
}
