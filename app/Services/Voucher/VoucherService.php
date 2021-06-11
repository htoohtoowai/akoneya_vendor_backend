<?php
namespace App\Services\Voucher;

use App\Repositories\Voucher\VoucherRepository;
use App\Exceptions\NotFoundException;
use App\Repositories\Order\OrderRepository;

class VoucherService
{
    public function __construct(VoucherRepository $voucherRepo,OrderRepository $orderRepo)
    {
       $this->voucherRepo  =$voucherRepo;
       $this->orderRepo = $orderRepo;
    }

    public function storeVoucher($request)
    {      
        $order = $this->orderRepo->getById($request->orderId); 
        if (! $order || !$this->voucherRepo->checkCancle($request->orderId) ) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $customerId = $order->customer_id;
        return $this->voucherRepo->storeVoucher($request, $customerId);
    }

    public function voucherDetail($voucherId,$request)
    {
        $voucher = $this->voucherRepo->checkVoucher($voucherId,$request);
        if(!$voucher)
        {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        return $this->voucherRepo->getById($voucherId);
    }
}
