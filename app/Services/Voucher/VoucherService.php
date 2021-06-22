<?php

namespace App\Services\Voucher;

use App\Exceptions\NotFoundException;
use App\Repositories\Order\OrderRepository;
use App\Repositories\Voucher\VoucherRepository;

class VoucherService
{
    public function __construct(VoucherRepository $voucherRepo, OrderRepository $orderRepo)
    {
        $this->voucherRepo = $voucherRepo;
        $this->orderRepo = $orderRepo;
    }

    public function vocherRecreate($request)
    {
        $order = $this->orderRepo->getById($request->orderId);

        if (!$order || !$this->voucherRepo->checkIsExistOldVoucher($request->oldVoucherId)) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return $this->voucherRepo->storeVoucher($request, $order);
    }

    public function voucherDetail($voucherId, $request)
    {
        $voucher = $this->voucherRepo->checkVoucher($voucherId, $request);

        if (!$voucher) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return $this->voucherRepo->getById($voucherId);
    }
}
