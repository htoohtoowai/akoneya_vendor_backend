<?php
namespace App\Repositories\Voucher;

use App\Repositories\BaseRepository;
use App\Models\Vouchers\VoucherMaster;
use App\Models\Vouchers\VoucherDetail;
use App\Repositories\VendorServices\ServiceTypeRepository;

class VoucherRepository extends BaseRepository
{
    public function __construct(VoucherMaster $model, VoucherDetail $vourcharDetailModel, ServiceTypeRepository $serviceTypeRepo)
    {
        $this->model = $model;
        $this->vourcharDetailModel =  $vourcharDetailModel;
        $this->serviceTypeRepo =  $serviceTypeRepo;
    }

    public function storeVoucher($request, $order)
    {
        $voucherMaster =[
                'order_id'=> $request->orderId,
                'customer_id' => $order->customer_id,
                'vendor_id' =>$order->vendor_id,
                'total_price'=> 0,
                'discount_percent' => $request->discountPercent,
                'discount_amount' => $request->discountAmount,
                'net_amount'=> 0,
                'status' => 0,
                'date' => date('Y-m-d'),
                'remark' => $request->remark
           ];
        $resultMaster = $this->create($voucherMaster);

        foreach ($request->details as $item) {
            $lineTotal =0;
            if ($item['discountAmount'] == 0 || $item['discountAmount'] == null || $item['discountAmount'] == "") {
                $lineTotal = ($item['price']*$item['qty']) -($item['price']*$item['qty']*$item['discountPercent']/100);
            } else {
                $lineTotal = ($item['price']*$item['qty']) -$item['discountAmount'];
            }
            if ($item['isFreeText']) {
                $description = $item['description'];
            } else {
                $serviceType = $this->serviceTypeRepo->getById($item['serviceTypeId']);
                $description = $serviceType->service_name.'-'.$serviceType->service_description;
            }

            $voucherDetail=[
                'voucher_master_id'=> $resultMaster->id,
                'service_type_id'=> $item['serviceTypeId'],
                'price' =>  $item['price'],
                'qty' =>   $item['qty'],
                'discount_percent' =>  $item['discountPercent'],
                'discount_amount' => $item['discountAmount'],
                'line_total'=>  $lineTotal ,
                'description' =>  $description
           ];
            $this->vourcharDetailModel->create($voucherDetail);
        }
        
        $totalPiceMaster = $this->vourcharDetailModel->where('voucher_master_id', $resultMaster->id)->sum('line_total');
        $netAmountMaster = 0;
        if ($request->discountAmount == 0 || $request->discountAmount == null || $request->discountAmount=="") {
            $netAmountMaster = $totalPiceMaster - ($totalPiceMaster * $request->discountPercent/100);
        } else {
            $netAmountMaster = $totalPiceMaster - $request->discountAmount;
        }
        
        $updateDataVoucherMaster = [
            'total_price' =>$totalPiceMaster,
            'net_amount'=> $netAmountMaster
        ];
        return $this->update($updateDataVoucherMaster, $resultMaster->id);
    }

    public function checkIsExistCancelled($orderId)
    {
        $lastData = $this->model->where('order_id', $orderId)->orderBy('id', 'desc')->first();
        return $lastData->status == config('enums.voucherStatus.cancle');
    }
    public function vocherCancel($id)
    {
        return $this->update(['status'=>1], $id);
    }
}
