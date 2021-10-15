<?php

namespace App\Services\PlumbingService;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Repositories\CustomerRepository;
use App\Services\RewardPointHistoryService;
use App\Services\ExperiencePointHistoryService;
use App\Repositories\PlumbingService\OrderRepository;
use App\Repositories\PlumbingService\VoucherRepository;
use App\Repositories\PointSettingRepository;
use App\Repositories\TransactionRepository;
use App\Repositories\VendorServices\VendorRepository;
use App\Repositories\VendorServices\VendorUserRepository;
use Illuminate\Http\Request;

class OrderService
{
    public function __construct(RewardPointHistoryService $pointHistoryService, OrderRepository $orderRepo, CustomerRepository $customerRepo, VendorRepository $vendorRepo, VendorUserRepository $vendorUserRepo, TransactionRepository $transactionRepo, PointSettingRepository $pointSettingRepo, VoucherRepository $voucherRepo, ExperiencePointHistoryService $expPointHistoryService)
    {
        $this->orderRepo = $orderRepo;
        $this->vendorRepo = $vendorRepo;
        $this->vendorUserRepo = $vendorUserRepo;
        $this->customerRepo = $customerRepo;
        $this->transactionRepo = $transactionRepo;
        $this->pointSettingRepo = $pointSettingRepo;
        $this->voucherRepo = $voucherRepo;
        $this->expPointHistoryService = $expPointHistoryService;
        $this->pointHistoryService = $pointHistoryService;
        $this->plumbingServiceCatId = config('enums.serviceCategory.plumbing');
    }

    public function getOrderList($filter, Request $request)
    {
        $userInfo = $this->orderRepo->getUserInfo($request->auth_user_id);

        $availableService = $this->orderRepo->checkAvailableServiceWithAuthId($this->plumbingServiceCatId, $request->auth_user_id);

        if (!$availableService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
        $zones = [];
        $township=[];
        $surveyStatus = (boolean)$request->surveyStatus;
        if (!$surveyStatus) {
            $areas = $this->orderRepo->getSerivceArealistByVendorIdAndServiceId($userInfo->vendor_id, $this->plumbingServiceCatId);

            if ($areas->isEmpty()) {
                return ['result' => [], 'nextId' => null];
            }
    
            foreach ($areas as $area) {
                $zones[] = $area->zone_id;
                $township[] = $area->township_id;
            }
        }
        
        $orderVendorInfo = $this->orderRepo->getOrderVendorInfo($userInfo->vendor_id);

        $orders = $this->orderRepo->getOrderList($filter, $request->nextId, $zones, $township, $orderVendorInfo, $surveyStatus);

        $totalCount = $orders->count();
        if ($totalCount > 10) {
            $this->nextId = $orders[10]->id;
            unset($orders[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ['result' => $orders, 'nextId' => $this->nextId];
    }

    public function getOrderDetails($id, $authUserId)
    {
        $order = $this->orderRepo->getPendingOrderById($id);
        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $vendorId = $this->orderRepo->getUserInfo($authUserId)->vendor_id;

        if ($order->survey_status == ('enums.survey.notSurvey')) {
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

    public function confirmOrder($request)
    {
        $this->checkValidation($request);

        $serviceCategory = $this->vendorRepo->getServiceCategoryID($request->serviceCategoryId);

        return $this->orderRepo->orderConfirm($request, $serviceCategory->id);
    }

    public function checkValidation($request)
    {
        $serviceCategory = $this->vendorRepo->getServiceCategoryID($request->serviceCategoryId);
        $order = $this->orderRepo->getById($request->orderId);

        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        if (!$order) {
            throw new NotFoundException(trans('message.orderIdNotFound'));
        }

        if ($request->serviceCategoryId == $this->plumbingServiceCatId && !$order->is_individual) {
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

    public function plumbingServiceOrderDone($serviceCategoryId, $request)
    {
        $vendorUser = $this->vendorUserRepo->getById($request->auth_user_id);
        if (!$vendorUser) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        $order = $this->orderRepo->getInprogressOrderData($serviceCategoryId, $request->orderId, $vendorUser->vendor_id);
        if (!$order) {
            throw new NotFoundException(trans('message.orderNotFound'));
        }

        $getTransaction = $this->transactionRepo->getTransactionData($request->orderId, $serviceCategoryId, $vendorUser->vendor_id);

        if (!$getTransaction) {
            throw new NotFoundException(trans('message.transactionNotFound'));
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

    public function doneOrder($serviceCatId, $request)
    {
        $vendorUser = $this->vendorUserRepo->getById($request->auth_user_id);

        if (!$vendorUser) {
            throw new BadRequestException(trans('message.notFoundMsg'));
        }
        $order = $this->orderRepo->getInprogressOrderData($serviceCatId, $request->orderId, $vendorUser->vendor_id);

        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $getTransaction = $this->transactionRepo->getTransactionData($request->orderId, $serviceCatId, $vendorUser->vendor_id);
        if (!$getTransaction) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $pointSetting = $this->pointSettingRepo->getPointSetting($serviceCatId);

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

    public function cancelOrder($orderId, $request)
    {
        return $this->orderRepo->cancelOrder($orderId, $request);
    }
}
