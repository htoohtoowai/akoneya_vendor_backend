<?php

namespace App\Repositories\Aircon;

use App\Models\Aircon\AirconOrderDetail;
use App\Models\Aircon\AirconQuotationDetail;
use App\Models\Order;
use App\Models\Quotation;
use App\Models\Vouchers\VoucherDetail;
use App\Models\Vouchers\VoucherMaster;
use App\Repositories\BaseRepository;
;

class QuotationRepository extends BaseRepository
{
    public function __construct(Quotation $model,AirconQuotationDetail $detailModel,VoucherMaster $voucherModel,VoucherDetail $voucherDetailModel,Order $orderModel,AirconOrderDetail $orderDetailModel)
    {
        $this->model = $model;
        $this->detailModel = $detailModel;
        $this->voucherModel = $voucherModel;
        $this->voucherDetailModel = $voucherDetailModel;
        $this->orderModel = $orderModel;
        $this->orderDetailModel = $orderDetailModel;
    }

    public function createQuotation($request)
    {
        $order = $this->orderModel->find($request->id);
        $details = $this->detailModel->where('order_id' , $request->id)->get();

        $quotation = $this->model->create([
            'vendor_id' =>  $request->auth_user_id,
            'order_id' => $request->id,
            'total' => $order->total_price
        ]);
        
        foreach ($details as $detail) {
            $this->detailModel->create([

            ]);
        }
    }

    public function checkOrderIsAvailable($orderId)
    {
        return $this->orderModel->find($orderId) !== null;
    }

    public function quotationCanCreate($orderId)
    {
        $order = $this->orderModel->find($orderId);
        if($order->survey_status == 2)
            return true;
        else
            return false;
    }
}
