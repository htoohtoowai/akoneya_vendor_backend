<?php
namespace App\Services\AirCon;

use App\Repositories\Aircon\OrderRepository;
use App\Exceptions\NotFoundException;
use App\Repositories\VendorServices\VendorRepository;
use App\Repositories\VendorServices\VendorUserRepository;
use App\Repositories\PointSettingRepository;
use App\Repositories\TransactionRepository;
use App\Repositories\CustomerRepository;
use App\Repositories\Voucher\VoucherRepository;
use App\Models\Customer;
use App\Exceptions\BadRequestException;

class OrderService
{
    public function __construct(OrderRepository $orderRepo, VendorRepository $vendorRepo, Customer $customerModel,VendorUserRepository $vendorUserRepo,TransactionRepository $transactionRepo,PointSettingRepository $pointSettingRepo,CustomerRepository $customerRepo,VoucherMasterRepository $voucherMasterRepo)
    {
        $this->orderRepo = $orderRepo;
        $this->vendorRepo = $vendorRepo;
        $this->vendorUserRepo = $vendorUserRepo;
        $this->pointSettingRepo = $pointSettingRepo;
        $this->customerRepo = $customerRepo;
        $this->transactionRepo = $transactionRepo;
        $this->houseKeepingId = config('enums.houseKeepingId');
        $this->voucherMasterRepo = $voucherMasterRepo;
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
        $vendorId =  $this->orderRepo->getUserInfo($authUserId)->vendor_id;

        $area = $this->orderRepo->getAreaByOrderId($order, $vendorId);
       
        if (!$area) {
            throw new NotFoundException(trans('message.areaNotFoundMsg'));
        }
        
        if ($order->vendor_id !=0) {
            if ($order->vendor_id !=$vendorId) {
                throw new BadRequestException(trans('message.notFoundMsg'));
            }
        }

        return $order;
    }

    public function orderConfirm($request)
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

        if ($request->serviceCategoryId == $this->houseKeepingId && !$order->is_individual) {
            $validator = validator(request()->all(), [
                'arrivalTime' => 'required'
            ]);

            if ($validator->fails()) {
                throw new NotFoundException(config('message.arrivalTimeRequired'));
            }
        } else {
            $validator = validator(request()->all(), [
                'estDuration' => 'required'
            ]);

            if ($validator->fails()) {
                throw new NotFoundException(config('message.estDurationRequired'));
            }
        }
    }

    public function doneOrder($serviceCategoryId, $request)
    {
        $vendorUser = $this->vendorUserRepo->getById($request->auth_user_id);
        if(!$vendorUser){
            throw new BadRequestException(trans('message.notFoundMsg')); 
        }
        $inProgressOrderData = $this->orderRepo->getInprogressOrderData($serviceCategoryId,$request->orderId,$vendorUser->vendor_id);
        if (!$inProgressOrderData) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $getTransaction = $this->transactionRepo->getTransactionData($request->orderId,$serviceCategoryId,$vendorUser->vendor_id);
        if (!$getTransaction) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $pointSetting = $this->pointSettingRepo->getPointSetting($serviceCategoryId);
        if($pointSetting){
            if($pointSetting->calculate_customer_point == config('enums.enableCalculatePoint')){
                $this->orderRepo->updateRewardPointToOrder($inProgressOrderData,$pointSetting->customer_point);
                $this->customerRepo->updatePointToCustomer($inProgressOrderData->customer_id,$pointSetting->customer_point);
            }
            if($pointSetting->calculate_vendor_point == config('enums.enableCalculatePoint')){
                $this->vendorUserRepo->updatePointToVendor($inProgressOrderData->vendor_id,$pointSetting->vendor_point);
            }
        }
        $this->orderRepo->doneOrder($inProgressOrderData,$getTransaction,$request->auth_user_id);
        $this->storeVoucher($request,$inProgressOrderData->customer_id);
        // return $this->orderRepo->doneOrder($inProgressOrderData,$getTransaction,$request->auth_user_id);
    }

    public function storeVoucher($request,$customerId)
    {
        $detail = $request->details;
        $totalPrice = 0;
        
        $data =[
            'order_id' => $request->orderId,
            'customer_id' => $customerId,
            'vendor_id' => $request->auth_user_id,
            'total_price' =>  0,
            'discount_percent' => $request->discountPercent,
            'discount_amount' => $request->discountAmount,
            'net_amount' => 0,
            'status' => config('enums.voucherStatus.success'),
            'date' => date('Y-m-d'),
            'remark' => $request->remark

        ];
        $this->voucherMasterRepo->create($data);
    }

    public function cancelOrder($serviceCategoryId, $orderId, $request)
    {
        return $this->orderRepo->cancelOrder($serviceCategoryId, $orderId, $request);
    }

    public function updateTransaction($request)
    {
        $this->checkValidation($request);
        return $this->orderRepo->updateTransaction($request);
    }
}
