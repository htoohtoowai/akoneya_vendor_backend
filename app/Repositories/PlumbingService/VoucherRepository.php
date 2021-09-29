<?php
namespace App\Repositories\PlumbingService;

use App\Models\PlumbingService\PlumbingServiceVoucherDetail;
use App\Models\Vouchers\VoucherDetail;
use App\Models\Vouchers\VoucherMaster;
use App\Repositories\BaseRepository;
use App\User;

class VoucherRepository extends BaseRepository
{
    public function __construct(VoucherMaster $model, VoucherDetail $vourcharDetailModel, User $vendorUsrModel, QuotationRepository $plumbingQuotationRepo, PlumbingServiceVoucherDetail $plumbingServiceVoucherDetail)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->vourcharDetailModel = $vourcharDetailModel;
        $this->plumbingQuotationRepo = $plumbingQuotationRepo;
        $this->plumbingServiceVoucherDetail = $plumbingServiceVoucherDetail;
        $this->voucherSignDirectory = config('media.voucherSignDirectory');
    }

    public function storeVoucher($request, $order)
    {
        if ($request->oldVoucherId != null) {
            $this->update(['status' => config('enums.voucherStatus.cancle')], $request->oldVoucherId);
        }

        $resultMaster = $this->create([
            'voucher_code' => $this->generateVoucherCode(),
            'order_id' => $request->orderId,
            'customer_id' => $order->customer_id,
            'vendor_id' => $order->vendor_id,
            'total_price' => 0,
            'discount_percent' => $request->discountPercent,
            'discount_amount' => $request->discountAmount,
            'net_amount' => 0,
            'point_discount' => getPlumbingServicePointDiscount($order->point) ,
            'status' => 0,
            'date' => date('Y-m-d H:i:s'),
            'remark' => $request->remark,
            'sign' => $request->sign != null ? base64ImageUploadToAkoneyaMedia($request->sign, $this->voucherSignDirectory) : null,
        ]);

        foreach ($request->details as $item) {
            if(isset($order->survey_status) && $order->survey_status == config('enums.survey.done')){
                $lineTotal = 0;
                if ($item['discountAmount'] == 0 || $item['discountAmount'] == null || $item['discountAmount'] == '') {
                    $lineTotal = ($item['price']) - ($item['price'] * $item['discountPercent'] / 100);
                } else {
                    $lineTotal = ($item['price']) - $item['discountAmount'];
                }
    
                $data = [];
                $data['voucher_master_id'] = $resultMaster->id;
                $data['service_type_id'] = $item['serviceTypeId'] == null ? 0 : $item['serviceTypeId'];
                $data['sub_service_category_id'] = $item['subServiceCatId'] == null ? 0 : $item['subServiceCatId'];
                $data['price'] = $item['price'];
                $data['discount_percent'] = $item['discountPercent'] ?? "";
                $data['discount_amount'] = $item['discountAmount'];
                $data['line_total'] = $lineTotal;
                $data['description'] = $item['description'];
                $data['free_text'] = $item['isFreeText'];
                
                $this->plumbingQuotationRepo->storeVoucherDetails($data);
            } else {
                $lineTotal = 0;
                if ($item['discountAmount'] == 0 || $item['discountAmount'] == null || $item['discountAmount'] == '') {
                    $lineTotal = $item['price'] - ($item['price'] * $item['discountPercent'] / 100);
                } else {
                    $lineTotal = $item['price'] - $item['discountAmount'];
                }
                $this->vourcharDetailModel->create([
                    'voucher_master_id' => $resultMaster->id,
                    'service_type_id' => $item['serviceTypeId'] == null ? 0 : $item['serviceTypeId'],
                    'price' => $item['price'],
                    'qty' => 0,
                    'discount_percent' => $item['discountPercent'],
                    'discount_amount' => $item['discountAmount'],
                    'line_total' => $lineTotal,
                    'description' => $item['description'],
                    'foc' => $item['isFoc'],
                    'free_text' => $item['isFreeText'],
               ]);
            }
            
        }

        
        if (isset($order->survey_status) && $order->survey_status == config('enums.survey.done')) {
            $totalPiceMaster = $this->plumbingServiceVoucherDetail->where('voucher_master_id', $resultMaster->id)->sum('line_total');
        } else {
            $totalPiceMaster = $this->vourcharDetailModel->where('voucher_master_id', $resultMaster->id)->sum('line_total');
        }
        
        $netAmountMaster = 0;
        if ($request->discountAmount == 0 || $request->discountAmount == null || $request->discountAmount == '') {
            $netAmountMaster = $totalPiceMaster - ($totalPiceMaster * $request->discountPercent / 100);
        } else {
            $netAmountMaster = $totalPiceMaster - $request->discountAmount;
        }

        $netAmountMaster = $netAmountMaster - getPlumbingServicePointDiscount($order->point);

        return $this->update([
            'total_price' => $totalPiceMaster,
            'net_amount' => $netAmountMaster,
        ], $resultMaster->id);
    }

    public function checkIsExistOldVoucher($oldVoucherId)
    {
        $oldVoucher = $this->getById($oldVoucherId);
        if (!$oldVoucher) {
            return false;
        }

        return $oldVoucher->status == config('enums.voucherStatus.success');
    }

    public function checkVoucher($voucherId, $request)
    {
        $vendorUser = $this->vendorUsrModel->where('id', $request->auth_user_id)->first();

        return $this->model->where('id', $voucherId)->where('vendor_id', $vendorUser->vendor_id)->first();
    }

    public function generateVoucherCode()
    {
        $lastVoucher = $this->model->orderBy('voucher_code', 'desc')->first();
        if ($lastVoucher) {
            return $lastVoucher->voucher_code + 1;
        }

        return '1000';
    }
}
