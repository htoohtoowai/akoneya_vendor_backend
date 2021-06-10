<?php
namespace App\Services\Voucher;

// use App\Repositories\Voucher\VoucherRepository;
use App\Exceptions\NotFoundException;
// use App\Repositories\Order\OrderRepository;

class VoucherService
{
    public function __construct()
    {
       
    }

    public function storeVoucher($request)
    {
<<<<<<< HEAD
        $order = $this->orderRepo->getById($request->orderId);
        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $customerId = $order->customer_id;
        return $this->voucherRepo->storeVoucher($request, $customerId);
=======
       return $request;
>>>>>>> 5bdbc325a47bb2a55f4952f703fbb13b3716232c
    }
}
