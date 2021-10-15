<?php

namespace App\Services\ElectricalService;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Filters\ElectricalService\DateFilter;
use App\Services\RewardPointHistoryService;
use App\Services\ExperiencePointHistoryService;
use App\Repositories\CustomerRepository;
use App\Repositories\ElectricalService\OrderRepository;
use App\Repositories\PointSettingRepository;
use App\Repositories\TransactionRepository;
use App\Repositories\VendorServices\VendorRepository;
use App\Repositories\VendorServices\VendorUserRepository;
use App\Repositories\Voucher\VoucherRepository;
use App\Repositories\ElectricalService\ElectricalVoucherRepository;
use Illuminate\Http\Request;

class OrderService
{
    public function __construct(RewardPointHistoryService $pointHistoryService, OrderRepository $orderRepo, VendorUserRepository $vendorUserRepo, VendorRepository $vendorRepo, TransactionRepository $transactionRepo, PointSettingRepository $pointSettingRepo, CustomerRepository $customerRepo, VoucherRepository $voucherRepo, ElectricalVoucherRepository $electricalVoucherRepo, ExperiencePointHistoryService $expPointHistoryService)
    {
        $this->orderRepo = $orderRepo;
        $this->vendorRepo = $vendorRepo;
        $this->transactionRepo = $transactionRepo;
        $this->pointSettingRepo = $pointSettingRepo;
        $this->vendorUserRepo = $vendorUserRepo;
        $this->customerRepo = $customerRepo;
        $this->voucherRepo = $voucherRepo;
        $this->electricalVoucherRepo = $electricalVoucherRepo;
        $this->electricalServiceCatId = config('enums.serviceCategory.electrical');
        $this->houseKeepingId = config('enums.houseKeepingId');
        $this->surveyDoneStatus = config('enums.survey.done');
        $this->pointHistoryService = $pointHistoryService;
        $this->expPointHistoryService = $expPointHistoryService;
    }

    public function getOrderList($filter, $request)
    {
        $userInfo = $this->orderRepo->getUserInfo($request->auth_user_id);

        $availableService = $this->orderRepo->checkAvailableServiceWithAuthId($this->electricalServiceCatId, $request->auth_user_id);

        if (!$availableService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        $zones=[];
        $township = [];
        $surveyStatus =(boolean)$request->surveyStatus;
        if (!$surveyStatus) {
            $areas = $this->orderRepo->getSerivceArealistByVendorIdAndServiceId($userInfo->vendor_id, $this->electricalServiceCatId);
            if ($areas->isEmpty()) {
                return ['result' => [], 'nextId' => null];
            }
    
            foreach ($areas as $area) {
                $zones[] = $area->zone_id;
                $township[] = $area->township_id;
            }
        }
        

        $orderVendorInfo = $this->orderRepo->getOrderVendorInfo($userInfo->vendor_id);

        $vendor = $this->vendorRepo->getVendorInfo($userInfo->vendor_id);

        $nextId = $request->nextId;
       
        $orders = $this->orderRepo->getOrderList($filter, (int) $nextId, $zones, $township, $orderVendorInfo, $vendor->is_individual, $surveyStatus);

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
        $availableService = $this->orderRepo->checkAvailableServiceWithAuthId($this->electricalServiceCatId, $authUserId);

        if (!$availableService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        $vendorId = $this->orderRepo->getUserInfo($authUserId)->vendor_id;
        
        $vendor = $this->vendorRepo->getVendorInfo($vendorId);

        $order = $this->orderRepo->getPendingOrderById($id);

        if($vendor->is_individual != $order->is_individual){
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        if ($order->survey_status ==  config('enums.survey.notSurvey')) {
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
        if ($request->serviceCategoryId != $this->electricalServiceCatId) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        $this->checkValidation($request);
        $serviceCategory = $this->vendorRepo->getServiceCategoryID($this->electricalServiceCatId);

        return $this->orderRepo->orderConfirm($request, $serviceCategory->id);
    }

    public function checkValidation($request)
    {
        $order = $this->orderRepo->getById($request->orderId);
        if (!$order) {
            throw new NotFoundException(trans('message.orderIdNotFound'));
        }

        if ($request->serviceCategoryId == $this->houseKeepingId && !$order->is_individual) {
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

    public function cancelOrder($orderId, $request)
    {
        return $this->orderRepo->cancelOrder($orderId, $request);
    }

    public function doneOrder($request)
    {
        $vendorUser = $this->orderRepo->getUserInfo($request->auth_user_id);
        $order = $this->orderRepo->checkOrderAvailable($request);
        if (!$order) {
            throw new NotFoundException(trans('message.orderNotFound'));
        }
    
        $getTransaction = $this->transactionRepo->getTransactionData($request->orderId, $this->electricalServiceCatId, $vendorUser->vendor_id);
        if (!$getTransaction) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }


        $this->checkAvailableServiceType($request->details, $order->is_individual);

        $pointSetting = $this->pointSettingRepo->getPointSetting($this->electricalServiceCatId);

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

        $this->orderRepo->updatePointHistory($order->id, $order->vendor_id, config('enums.orderStatus.inProgress'), config('enums.orderStatus.done'));
        if (isset($order->survey_status) && $order->survey_status == $this->surveyDoneStatus) {
            $this->electricalVoucherRepo->storeVoucher($request, $order);
        } else {
            $this->voucherRepo->storeVoucher($request, $order);
        }
        $rewardPointHistory =$this->pointHistoryService->storeRewardPointHistory($this->electricalServiceCatId, $order->customer_id);

        $expPointHistory = $this->expPointHistoryService->storeRewardExperiencePointHistory($this->electricalServiceCatId, $order);

        $this->customerRepo->updateRewardPointAndLevel($expPointHistory, $rewardPointHistory);
    }

    private function checkAvailableServiceType($details, $isIndividual)
    {
        foreach ($details as $detail) {
            $voucherServiceType = $this->orderRepo->checkVoucherDetailServiceTypeAvailable($detail, $isIndividual);
            if (!$voucherServiceType) {
                throw new NotFoundException(trans('message.serviceTypeNotFound'));
            }
        }
    }
}
