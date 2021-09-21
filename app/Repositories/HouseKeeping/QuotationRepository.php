<?php

namespace App\Repositories\HouseKeeping;

use App\Models\HousekeepingService\HousekeepingServiceOrderDetail;
use App\Models\HousekeepingService\HousekeepingServiceQuotationDetail;
use App\Models\Order;
use App\Models\Quotation;
use App\Models\Service\ServiceType;
use App\Models\Vouchers\VoucherDetail;
use App\Models\Vouchers\VoucherMaster;
use App\Repositories\BaseRepository;

;

class QuotationRepository extends BaseRepository
{
    public function __construct(Quotation $model, HousekeepingServiceQuotationDetail $quotationDetailModel, VoucherMaster $voucherModel, VoucherDetail $voucherDetailModel, Order $orderModel, HousekeepingServiceOrderDetail $orderDetailModel, ServiceType $serviceType)
    {
        $this->model = $model;
        $this->quotationDetailModel = $quotationDetailModel;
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

    public function getQuotationListByOrderId($id)
    {
        return $this->model->where('order_id', $id)->get();
    }
    public function getList($authId)
    {
        $vendorId = $this->getUserInfo($authId)->vendor_id;
        return $this->model->where('vendor_id', $vendorId)->get();
    }
}
