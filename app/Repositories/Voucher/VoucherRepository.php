<?php
namespace App\Repositories\Voucher;

use App\Repositories\BaseRepository;
use App\Models\Vouchers\VoucherMaster;
use App\Models\Vendors\VendorUser;

class VoucherRepository extends BaseRepository
{
    public function __construct(VoucherMaster $model)
    {
        $this->model = $model;
    }

    public function storeVoucher($request, $customerId)
    {
        $voucherMaster =[
                'order_id'=> $request->orderId,
                'customer_id' => $customerId,
                'vendor_id' => auth()->user()->vendor_id,
                'total_price'=> 0,
                'discount_percent' => $request->discountPercent,
                'discount_amount' => $request->discountAmount,
                'net_amount'=> 0,
                'status' => 0,
                'date' => date('Y-m-d'),
                'remark' => $request->remark
           ];

        $resultMaster = $this->model->create($voucherMaster);
        foreach ($request->details as $item) {
            if ($precentAmount == 0 || $precentAmount == null) {
                $total_price = ($price*$qty) -$precentAmount;
            } else {
                $total_price = ($item->price*$item->qty) -($item->price*$item->qty*$percent/100);
            }
            $voucherDetail=[
                'voucher_master_id'=> $resultMaster->id,
                'service_type_id'=> $item->serviceTypeId,
                'price' =>  $item->price,
                'qty' =>   $item->qty,
                'discount_percent' =>  $item->discountPercent,
                'discount_amount' => $item->discountAmount,
                'line_total'=> "",
                'description' =>  $item->description,
           ];
            $this->model->create($voucherDetail);
        }

        // foreach ($orderItems as $orderItem) {
        //     $estimatePrice = $this->servicePriceRepo->getServiceEstimatePrice(config('enums.serviceCategory.aircon'), $orderItem['serviceTypeId']);
        //     $orderDetailTotalPrice = $orderItem['quantity'] * $estimatePrice;
        //     $orderTotalPrice += $orderDetailTotalPrice;

        //     $this->model->create();
        // }

        // return $orderTotalPrice;

       
        

        // return ;
    }
}
