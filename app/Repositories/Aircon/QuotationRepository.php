<?php

namespace App\Repositories\Aircon;

use App\Models\Aircon\AirconOrderDetail;
use App\Models\Aircon\AirconQuotationDetail;
use App\Models\Order;
use App\Models\Quotation;
use App\Models\Service\ServiceType;
use App\Models\Vouchers\VoucherDetail;
use App\Models\Vouchers\VoucherMaster;
use App\Repositories\BaseRepository;

;

class QuotationRepository extends BaseRepository
{
    public function __construct(Quotation $model, AirconQuotationDetail $detailModel, VoucherMaster $voucherModel, VoucherDetail $voucherDetailModel, Order $orderModel, AirconOrderDetail $orderDetailModel, ServiceType $serviceType)
    {
        $this->model = $model;
        $this->detailModel = $detailModel;
        $this->voucherModel = $voucherModel;
        $this->voucherDetailModel = $voucherDetailModel;
        $this->orderModel = $orderModel;
        $this->orderDetailModel = $orderDetailModel;
        $this->serviceType = $serviceType;
        $this->surveyPending = config('enums.survey.pending');
        $this->surveyDone = config('enums.survey.done');
        $this->quoteCreated = config('enums.quotation.createdByVendor');
        $this->quoteSent = config('enums.quotation.sendToCustomer');
        $this->quoteReject = config('enums.quotation.rejectCustomer');
        $this->quoteAccept = config('enums.quotation.acceptCustomer');
        $this->quoteRejectOperator = config('enums.quotation.rejectOperator');
        $this->quoteAcceptOperator = config('enums.quotation.acceptOperator');
    }

    public function createQuotation($request)
    {
        $order = $this->orderModel->find($request->id);
        $details = $request->details;
        $data = [
            'vendor_id' =>  $request->auth_user_id,
            'order_id' => $request->id,
            'total' => $order->total_price,
            'discount' => $request->discount ?? 0,
            'net_amount' => $order->total_price - 0,
            'status' => $this->quoteCreated
        ];

        if ($request->has('oldQuotationId')) {
            $data['parent_quotation_id'] = $request->oldQuotationId;
        }

        $quotation = $this->model->create($data);

        foreach ($details as $detail) {
            $this->detailModel->create([
                'quotation_id' => $quotation->id,
                'name' =>  $detail->itemName,
                'quantity' => $detail->quantity,
                'price' => $detail->price,
                'customer_remark' => $detail->remark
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
        if ($order->survey_status == $this->surveyPending) {
            return true;
        } else {
            return false;
        }
    }

    public function getQuotationListByOrderId($id)
    {
        return $this->model->where('order_id', $id)->get();
    }
}
