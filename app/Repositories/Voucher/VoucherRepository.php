<?php
namespace App\Repositories\Voucher;

use App\Repositories\BaseRepository;
use App\Models\Vouchers\VoucherMaster;
use App\Models\Vendors\VendorUser;

class VoucherRepository extends BaseRepository
{
    public function __construct(VoucherMaster $model, VendorUser $vendorUserModel, VoucherRepository $voucherRepo)
    {
        $this->model = $model;
        $this->vendorUserModel = $vendorUserModel;
        $this->voucherRepo = $voucherRepo;
    }

    public function storeVoucher($request, $customerId)
    {
        return "dd";
        //     $voucherMaster =[
    //         'order_id'=> $request->orderId,
    //         'customer_id' => $customerId,
    //         'vendor_id' => ,
    //         'total_price'=> ,
    //         'discount_percent' => $request->discountPercent,
    //         'discount_amount' => $request->discountAmount,
    //         'net_amount'=> ,
    //         'status' => 0,
    //         'date' => date('Y-m-d'),
    //         'remark' => $request->remark
    //    ];
    }
}
