<?php

namespace App\Repositories\HouseKeeping;

use App\Models\HousekeepingService\HousekeepingServiceOrderDetail;
use App\Models\HousekeepingService\HousekeepingServiceQuotationDetail;
use App\Models\HousekeepingService\SurveyInformation;
use App\Models\OrderVendor;
use App\Models\PointHistory;
use App\Models\Transaction;
use App\Models\Order;
use App\Models\Quotation;
use App\Models\Service\ServiceType;
use App\Models\Vendors\VendorAvaliableService;
use App\Models\Vouchers\VoucherDetail;
use App\Models\Vouchers\VoucherMaster;
use App\Repositories\BaseRepository;

;

class QuotationRepository extends BaseRepository
{
    public function __construct(Quotation $model, HousekeepingServiceQuotationDetail $quotationDetailModel, VoucherMaster $voucherModel, VoucherDetail $voucherDetailModel, Order $orderModel, HousekeepingServiceOrderDetail $orderDetailModel, ServiceType $serviceType, VendorAvaliableService $vendorAvaliableServiceModel,OrderVendor $surveyOrderVendorModel)
    {
        $this->model = $model;
        $this->quotationDetailModel = $quotationDetailModel;
        $this->voucherModel = $voucherModel;
        $this->voucherDetailModel = $voucherDetailModel;
        $this->orderModel = $orderModel;
        $this->orderDetailModel = $orderDetailModel;
        $this->serviceType = $serviceType;
        $this->vendorAvaliableServiceModel = $vendorAvaliableServiceModel;
        $this->surveyOrderVendorModel = $surveyOrderVendorModel;
        $this->serviceCatId = config('enums.houseKeepingId');
        $this->pricePerPoint = config('point.airconservice.price_per_point');
        $this->notSurvey = config('enums.survey.notSurvey');
        $this->surveyPending = config('enums.survey.pending');
        $this->surveyDone = config('enums.survey.done');
        $this->quoteCreated = config('enums.quotation.createdByVendor');
        $this->quoteSent = config('enums.quotation.sendToCustomer');
        $this->quoteReject = config('enums.quotation.rejectCustomer');
        $this->quoteAccept = config('enums.quotation.acceptCustomer');
        $this->quoteRejectOperator = config('enums.quotation.rejectOperator');
        $this->quoteAcceptOperator = config('enums.quotation.acceptOperator');
        $this->quoteAcceptVendor = config('enums.quotation.acceptVendor');
        $this->orderPending = config('enums.order.pending');
        $this->orderConfirmed = config('enums.order.confirmed');
        $this->orderDone = config('enums.order.done');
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

    public function createQuotation($request)
    {
        $details = $request->details;
        $data = [
            'vendor_id' =>  $this->getUserInfo($request->auth_user_id)->vendor_id,
            'order_id' => $request->id,
            'total' => 0,
            'discount' => $request->discount ?? 0,
            'net_amount' => 0,
            'status' => $this->quoteCreated,
            'remark' => $request->remark,
            'quotation_code' => $this->generateQuotationCode(),
            'cover_letter' => $request->coverLetter
        ];

        if ($request->isRecreate == true) {
            $data['parent_quotation_id'] = ($this->model->where('vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)->where('status', $this->quoteRejectOperator)->latest()->first())->id;
        }

        $total_price = 0;
        $quotation = $this->model->create($data);

        foreach ($details as $detail) {
            $detailData = [
                'quotation_id' => $quotation->id,
                'service_type_id' =>  $detail['serviceTypeId'],
                'square_feet' => $detail['squareFeet'],
                'duration' => $detail['duration'],
                'note' => $detail['note'],
                'price' => $detail['price'],
                'total_price' => $detail['price']
            ];
            
            $total_price += $detail['price'];

            $this->quotationDetailModel->create($detailData);
        }

        $quotation->update(['total' => $total_price, 'net_amount' => $total_price - $request->discount]);
    }

    // Validations
    public function checkVendorAvaiableService($request)
    {
        return $this->vendorAvaliableServiceModel->where('vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)->where('service_category_id',  $this->serviceCatId)->first() !== null;
    }

    public function checkOrderIsAvailable($request)
    {
        return $this->orderModel->where('id', $request->id)->where('survey_status', '<>', $this->notSurvey)->first() !== null;
    }

    public function checkOrderHasVendor($request)
    {
        return $this->surveyOrderVendorModel->where('order_id', $request->id)->where('vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)->first() !== null;
    }

    public function canReCreateQuotation($request)
    {
        return $this->model->where('vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)->where('status', $this->quoteRejectOperator)->where('order_id', $request->id)->latest()->first() !== null;
    }

    public function hasAlreadyRecreating($request)
    {
        return $this->model->where('vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)->where('status', $this->quoteCreated)->where('order_id', $request->id)->where('parent_quotation_id', '<>', 0)->first() !== null;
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

    public function checkQuotationIsDuplicate($request)
    {
        $order = $this->orderModel->find($request->id);
        return $this->model->where('vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)->where('order_id', $order->id)->first() == null;
    }

    public function checkServiceTypeAvailable($serviceTypeId)
    {
        return $this->serviceType->where('service_category_id', $this->serviceCatId)->where('id', $serviceTypeId)->first() !== null;
    }

    // Utilties
    public function generateQuotationCode()
    {
        $lastQuotation = $this->model->orderBy('quotation_code', 'desc')->first();
        if ($lastQuotation) {
            return $lastQuotation->quotation_code + 1;
        }

        return '1000';
    }
}
