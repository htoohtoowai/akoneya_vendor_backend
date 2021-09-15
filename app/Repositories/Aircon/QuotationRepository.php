<?php

namespace App\Repositories\Aircon;

use App\Models\Aircon\AirconOrderDetail;
use App\Models\Aircon\AirconQuotationDetail;
use App\Models\Order;
use App\Models\Quotation;
use App\Models\Service\ServiceType;
use App\Models\Aircon\SurveyInformation;
use App\Models\OrderVendor;
use App\Models\Vouchers\VoucherDetail;
use App\Models\Vouchers\VoucherMaster;
use App\Repositories\BaseRepository;

;

class QuotationRepository extends BaseRepository
{
    public function __construct(Quotation $model, AirconQuotationDetail $detailModel, VoucherMaster $voucherModel, VoucherDetail $voucherDetailModel, Order $orderModel, AirconOrderDetail $orderDetailModel, ServiceType $serviceType, SurveyInformation $surveyInfoModel, OrderVendor $surveyOrderVendorModel)
    {
        $this->model = $model;
        $this->detailModel = $detailModel;
        $this->voucherModel = $voucherModel;
        $this->voucherDetailModel = $voucherDetailModel;
        $this->orderModel = $orderModel;
        $this->orderDetailModel = $orderDetailModel;
        $this->serviceCategoryId = config('enums.serviceCategory.aircon');
        $this->serviceType = $serviceType;
        $this->surveyInfoModel = $surveyInfoModel;
        $this->surveyOrderVendorModel = $surveyOrderVendorModel;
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
            'cover_letter' => $request->cover_letter
        ];

        if($request->is_recreate == true)
        {
            $data['parent_quotation_id'] = ($this->model->where('vendor_id' , $this->getUserInfo($request->auth_user_id)->vendor_id)->where('status' , $this->quoteReject)->latest()->first())->id;
        }

        $total_price = 0;
        $quotation = $this->model->create($data);

        foreach ($details as $detail) {
            $detailData = [
                'quotation_id' => $quotation->id,
                'service_type_id' =>  $detail['service_type_id'],
                'quantity' => $detail['quantity'],
                'price' => $detail['price'],
                'line_total' => $detail['price'] * $detail['quantity'],
                'discount_percent' => $detail['discount_percent'],
                'discount_amount' => $detail['discount_amount'],
                'aircon_type_id' => $detail['aircon_type_id'],
                'aircon_power_id' => $detail['aircon_power_id'],
                'is_free_text' => $detail['is_free_text'],
            ];

            if ($detail['is_free_text'] == true) {
                $detailData['description'] = $detail['description'];
            } else {
                $detailData['description'] = "";
            }
            $total_price += $detail['price'] * $detail['quantity'];
            $this->detailModel->create($detailData);
        }

        $quotation->update(['total' => $total_price,'net_amount' => $total_price - $request->discount]);
    }

    public function acceptQuotation($request)
    {
        $order = $this->orderModel->find($request->id);
        $quotation = $this->model->find($request->quotationId);
        $order->update(['order_status' => config('enums.orderStatus.inProgress') , 'survey_status' => config('enums.survey.done')]);
        $quotation->update(['status' => $this->quoteAcceptVendor]);
    }

    public function getSurveyInformations($request)
    {
        return $this->surveyInfoModel->where('order_id',$request->id)->get();
    }

    public function isQuotationExist($request)
    {
        return $this->model->where('id',$request->quotationId)->where('order_id',$request->id)->where('vendor_id',$this->getUserInfo($request->auth_user_id)->vendor_id)->where('status',$this->quoteAccept)->first() !== null;
    }

    public function isQuotationAlreadyConfirmed($request)
    {
        return $this->orderModel->where('id',$request->id)->where('survey_status',$this->surveyDone)->where('order_status',config('enums.orderStatus.inProgress'))->where('vendor_id',0)->first() !== null;
    }

    public function checkOrderIsAvailable($request)
    {
        return $this->orderModel->where('id',$request->id)->where('survey_status','<>',$this->notSurvey)->first() !== null;
    }

    public function checkOrderHasVendor($request)
    {
        return $this->surveyOrderVendorModel->where('order_id',$request->id)->where('vendor_id',$this->getUserInfo($request->auth_user_id)->vendor_id)->first() !== null;
    }

    public function canReCreateQuotation($request)
    {
        return $this->model->where('vendor_id' , $this->getUserInfo($request->auth_user_id)->vendor_id)->where('status' , $this->quoteReject)->where('order_id' , $request->id)->latest()->first() !== null;
    }

    public function hasAlreadyRecreating($request)
    {
        return $this->model->where('vendor_id' , $this->getUserInfo($request->auth_user_id)->vendor_id)->where('status' , $this->quoteCreated)->where('order_id' , $request->id)->where('parent_quotation_id' ,'<>',0)->first() !== null;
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
        return $this->model->where('vendor_id' , $this->getUserInfo($request->auth_user_id)->vendor_id)->where('order_id' , $order->id)->first() == null;
    }

    public function getQuotationListByOrderId($id)
    {
        return $this->model->where('order_id', $id)->get();
    }

    public function generateQuotationCode()
    {
        $lastQuotation = $this->model->orderBy('quotation_code', 'desc')->first();
        if ($lastQuotation) {
            return $lastQuotation->quotation_code + 1;
        }

        return '1000';
    }

    public function checkServiceTypeAvailable($serviceTypeId)
    {
        return $this->serviceType->where('service_category_id', $this->serviceCategoryId)->where('id', $serviceTypeId)->first() !== null;
    }

    
}
