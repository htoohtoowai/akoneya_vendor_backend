<?php

namespace App\Services\HouseKeeping;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Repositories\Aircon\OrderRepository as AirconOrderRepository;
use App\Repositories\CustomerRepository;
use App\Repositories\HouseKeeping\OrderRepository;
use App\Repositories\HouseKeeping\QuotationRepository;
use App\Repositories\HouseKeeping\VoucherRepository as HouseKeepingVoucherRepository;
use App\Repositories\PointSettingRepository;
use App\Repositories\TransactionRepository;
use App\Repositories\VendorServices\VendorUserRepository;
use App\Repositories\Voucher\VoucherRepository;
use App\Services\RewardPointHistoryService;
use App\Services\ExperiencePointHistoryService;

class OrderService
{
    public function __construct(
        OrderRepository $orderRepo,
        VendorUserRepository $vendorUserRepo,
        TransactionRepository $transactionRepo,
        PointSettingRepository $pointSettingRepo,
        AirconOrderRepository $airConOrderRepo,
        CustomerRepository $customerRepo,
        VoucherRepository $voucherRepo,
        HouseKeepingVoucherRepository $hkVoucherRepo,
        RewardPointHistoryService $pointHistoryService,
        ExperiencePointHistoryService $expPointHistoryService
    ) {
        $this->orderRepo = $orderRepo;
        $this->vendorUserRepo = $vendorUserRepo;
        $this->airConOrderRepo = $airConOrderRepo;
        $this->customerRepo = $customerRepo;
        $this->transactionRepo = $transactionRepo;
        $this->pointSettingRepo = $pointSettingRepo;
        $this->voucherRepo = $voucherRepo;
        $this->hkVoucherRepo = $hkVoucherRepo;
        $this->pointHistoryService = $pointHistoryService;
        $this->expPointHistoryService = $expPointHistoryService;
    }

    public function houseKeepingorderDetail($orderId, $authUserId)
    {
        $data = $this->orderRepo->orderInfoById($orderId, $authUserId);

        if (!$data) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return $this->orderRepo->getHouseKeepingOrderStatusAndId($orderId, $authUserId);
    }

    public function houseKeepingOrderDone($serviceCategoryId, $request)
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

        $this->orderRepo->updatePointHistory($order->id, $order->vendor_id, config('enums.orderStatus.inProgress'), config('enums.orderStatus.done'));
        $this->hkVoucherRepo->storeVoucher($request, $order);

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

        $this->orderRepo->updatePointHistory($order->id, $order->vendor_id, config('enums.orderStatus.inProgress'), config('enums.orderStatus.done'));
    }

    public function getHouseKeepingOrderList($filter, $request)
    {
        return $this->orderRepo->getHouseKeepingOrderListByServiceIdAndAuthId($filter, $request);
    }
}
