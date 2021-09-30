<?php
namespace App\Repositories\Voucher;

use App\Models\HousekeepingService\HKVoucherDetail;
use App\Models\Vouchers\VoucherDetail;
use App\Models\Vouchers\VoucherAirconDetail;
use App\Models\Vouchers\VoucherMaster;
use App\Models\ElectricalService\ElectricalServiceVoucherDetail;
use App\Repositories\BaseRepository;
use App\Repositories\PlumbingService\QuotationRepository;
use App\User;

class VoucherRepository extends BaseRepository
{
    public function __construct(VoucherMaster $model, VoucherDetail $vourcharDetailModel, VoucherAirconDetail $voucherAirconDetail, User $vendorUsrModel, QuotationRepository $plumbingQuotationRepo, ElectricalServiceVoucherDetail $electricalVoucherDetail, HKVoucherDetail $hKVoucherDetail)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->vourcharDetailModel = $vourcharDetailModel;
        $this->voucherAirconDetail = $voucherAirconDetail;
        $this->hKVoucherDetail = $hKVoucherDetail;
        $this->plumbingQuotationRepo = $plumbingQuotationRepo;
        $this->voucherSignDirectory = config('media.voucherSignDirectory');
        $this->surveyDoneStatus = config('enums.survey.done');
        $this->airconServiceCategoryId = config('enums.serviceCategory.aircon');
        $this->housekeepingServiceCategoryId = config('enums.serviceCategory.housekeeping');
        $this->electricalVoucherDetail = $electricalVoucherDetail;
        $this->voucherSignDirectory = config('media.voucherSignDirectory');
        $this->surveyDoneStatus = config('enums.survey.done');
        $this->electricalServiceCategoryId = config('enums.serviceCategory.electrical');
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
            'status' => (isset($order->survey_status) && $order->survey_status == $this->surveyDoneStatus) ? 2 : 0,
            'date' => date('Y-m-d H:i:s'),
            'remark' => $request->remark,
            'sign' => $request->sign != null ? base64ImageUploadToAkoneyaMedia($request->sign, $this->voucherSignDirectory) : null,
        ]);

        foreach ($request->details as $item) {
            if ($order->service_category_id == 1) {
                $lineTotal = 0;
                if ($item['discountAmount'] == 0 || $item['discountAmount'] == null || $item['discountAmount'] == '') {
                    $lineTotal = ($item['price'] * $item['qty']) - ($item['price'] * $item['qty'] * $item['discountPercent'] / 100);
                } else {
                    $lineTotal = ($item['price'] * $item['qty']) - $item['discountAmount'];
                }
    
                $data = [];
                $data['voucher_master_id'] = $resultMaster->id;
                $data['service_type_id'] = $item['serviceTypeId'] == null ? 0 : $item['serviceTypeId'];
                $data['price'] = $item['price'];
                $data['discount_percent'] = $item['discountPercent'] ?? "";
                $data['discount_amount'] = $item['discountAmount'];
                $data['description'] = $item['description'];
                $data['free_text'] = $item['isFreeText'];
                $data['line_total'] = $lineTotal;
                $data['qty'] = $item['qty'];

                if (isset($order->survey_status) && $order->survey_status == $this->surveyDoneStatus) {
                    if ($order->service_category_id == $this->airconServiceCategoryId) {
                        $this->voucherAirconDetail->create($data);
                    } elseif ($order->service_category_id == $this->housekeepingServiceCategoryId) {
                        $data['duration'] = $item['duration'] ?? 0;
                        $data['square_feet'] = $item['squareFeet'] ?? 0;
                        $this->voucherAirconDetail->create($data);
                    } elseif ($order->service_category_id == $this->electricalServiceCategoryId) {
                        unset($data['description'], $data['free_text'], $data['line_total'], $data['qty']);
                        $data['sub_service_category_id'] = $item['subServiceCategoryId'] ?? 0;
                        $data['building_type_id'] = $item['buildingTypeId'] ?? 0;
                        $data['electrical_service_category_id'] = $item['electricalServiceCategoryId'] ?? 0;
                        $data['quantity'] = $item['qty'];
                        $data['total_price'] = $lineTotal;
                        $this->electricalVoucherDetail->create($data);
                    }
                } else {
                    $data['foc'] = $item['isFoc'];
                    $this->vourcharDetailModel->create($data);
                }
            }
        }

        if (isset($order->survey_status) && $order->survey_status == config('enums.survey.done')) {
            if ($order->service_category_id == $this->airconServiceCategoryId) {
                $totalPiceMaster = $this->voucherAirconDetail->where('voucher_master_id', $resultMaster->id)->sum('line_total');
            } elseif ($order->service_category_id == $this->housekeepingServiceCategoryId) {
                $totalPiceMaster = $this->voucherAirconDetail->where('voucher_master_id', $resultMaster->id)->sum('line_total');
            } elseif ($order->service_category_id == $this->electricalServiceCategoryId) {
                $totalPiceMaster = $this->electricalVoucherDetail->where('voucher_master_id', $resultMaster->id)->sum('total_price');
            }
        } else {
            $totalPiceMaster = $this->vourcharDetailModel->where('voucher_master_id', $resultMaster->id)->sum('line_total');
        }
        
        $netAmountMaster = 0;

        if ($request->discountAmount == 0 || $request->discountAmount == null || $request->discountAmount == '') {
            $netAmountMaster = $totalPiceMaster - ($totalPiceMaster * ($request->discountPercent / 100));
        } else {
            $netAmountMaster = $totalPiceMaster - $request->discountAmount;
        }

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
