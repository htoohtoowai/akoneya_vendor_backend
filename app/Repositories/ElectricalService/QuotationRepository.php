<?php

namespace App\Repositories\ElectricalService;

use App\Models\ElectricalService\ElectricalServiceOrderDetails;
use App\Models\ElectricalService\ElectricalServiceQuotationDetail;
use App\Models\ElectricalService\ElectricalServiceSurveyInformation;
use App\Models\Order;
use App\Models\OrderVendor;
use App\Models\PointHistory;
use App\Models\Quotation;
use App\Models\Service\ServicePrice;
use App\Models\Service\ServiceType;
use App\Models\Transaction;
use App\Models\Vouchers\VoucherDetail;
use App\Models\Vouchers\VoucherMaster;
use App\Repositories\BaseRepository;
use App\Services\CustomerNotificationService;

class QuotationRepository extends BaseRepository
{
    public function __construct(
        Quotation $model,
        ElectricalServiceQuotationDetail $detailModel,
        ElectricalServiceOrderDetails $electricalOrderDetails,
        ServicePrice $srvPriceModel,
        VoucherMaster $voucherModel,
        VoucherDetail $voucherDetailModel,
        Order $orderModel,
        ServiceType $serviceType,
        ElectricalServiceSurveyInformation $surveyInfoModel,
        OrderVendor $surveyOrderVendorModel,
        Transaction $transactionModel,
        PointHistory $pointHistoryModel,
        CustomerNotificationService $customerNotificationService
    ) {
        $this->model = $model;
        $this->detailModel = $detailModel;
        $this->voucherModel = $voucherModel;
        $this->voucherDetailModel = $voucherDetailModel;
        $this->orderModel = $orderModel;
        $this->serviceCategoryId = config('enums.serviceCategory.electrical');
        $this->serviceType = $serviceType;
        $this->surveyInfoModel = $surveyInfoModel;
        $this->surveyOrderVendorModel = $surveyOrderVendorModel;
        $this->transactionModel = $transactionModel;
        $this->pointHistoryModel = $pointHistoryModel;
        $this->electricalOrderDetails = $electricalOrderDetails;
        $this->srvPriceModel = $srvPriceModel;
        $this->customerNotificationService = $customerNotificationService;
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
        $this->perPage = config('enums.perPage');
    }

    public function getSurveyList($request)
    {
        $user_id = $this->getUserInfo($request->auth_user_id)->vendor_id;
        $orderIds = $this->surveyOrderVendorModel->where('vendor_id', $user_id)->pluck('order_id')->toArray();

        $getAll = $this->orderModel->whereIn('id', $orderIds)
                    ->where('service_category_id',$this->serviceCategoryId)
                    ->where(function ($query) use ($request) {
                        if ($request->nextId != 0) {
                            $query->where('id', '<=', $request->nextId);
                        }
                    })->orderBy('id', 'DESC')->limit($this->perPage + 1)->get();
        $totalCount = $getAll->count();

        if ($totalCount > $this->perPage) {
            $this->nextId = $getAll[$this->perPage]->id;
            unset($getAll[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ['result' => $getAll, 'nextId' => $this->nextId];
    }

    public function getSurveyInformations($request)
    {
        return $this->orderModel->where('id', $request->id)->first();
    }

    public function getQuotationList($authId, $nextId)
    {
        $vendorId = $this->getUserInfo($authId)->vendor_id;
        
        $getAll = $this->model->where('quotations.vendor_id', $vendorId)
                        ->join('orders','orders.id','=','quotations.order_id')
                        ->select('quotations.*')
                        ->where('service_category_id',$this->serviceCategoryId)
                        ->where(function ($query) use ($nextId) {
                            if ($nextId != 0) {
                                $query->where('quotations.id', '<=', $nextId);
                            }
                        })->orderBy('quotations.id', 'DESC')->limit($this->perPage + 1)->get();

        $totalCount = $getAll->count();

        if ($totalCount > $this->perPage) {
            $this->nextId = $getAll[$this->perPage]->id;
            unset($getAll[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ['result' => $getAll, 'nextId' => $this->nextId];
    }

    public function createQuotation($request)
    {
        $details = $request->details;
        $data = [
            'vendor_id' => $this->getUserInfo($request->auth_user_id)->vendor_id,
            'order_id' => $request->id,
            'total' => 0,
            'discount' => $request->discount ?? 0,
            'net_amount' => 0,
            'status' => $this->quoteCreated,
            'remark' => $request->remark,
            'quotation_code' => $this->generateQuotationCode(),
            'cover_letter' => $request->coverLetter,
        ];

        if ($request->isRecreate == true) {
            $data['parent_quotation_id'] = ($this->model->where('vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)->where('status', $this->quoteRejectOperator)->latest()->first())->id;
        }

        $total_price = 0;
        $quotation = $this->model->create($data);

        foreach ($details as $detail) {
            $detailData = [
                'quotation_id' => $quotation->id,
                'quantity' => $detail['quantity'],
                'note' => $detail['note'] ?? '',
                'is_free_text' => $detail['isFreeText'] ?? 0,
                'price' => $detail['price'],
                'service_type_id' => $detail['serviceTypeId'],
                'electrical_service_category_id' => $detail['electricalServiceCategoryId'],
                'sub_service_category_id' => $detail['subServiceCategoryId'],
                'building_type_id' => $detail['buildingTypeId'],
            ];

            if ($detail['discountAmount'] !== 0) {
                $detailData['discount_percent'] = 0;
                $detailData['discount_amount'] = $detail['discountAmount'];
                $detailData['total_price'] = ($detail['price'] * $detail['quantity']) - $detail['discountAmount'];
                $total_price += $detailData['total_price'];
            } else {
                $detailData['discount_amount'] = 0;
                $detailData['discount_percent'] = $detail['discountPercent'];
                $detailData['total_price'] = ($detail['price'] * $detail['quantity']) - (($detail['price'] * $detail['quantity']) * ($detail['discountPercent'] / 100));
                $total_price += $detailData['total_price'];
            }

            $this->detailModel->create($detailData);
        }

        $quotation->update(['total' => $total_price, 'net_amount' => $total_price - $request->discount]);
    }

    public function acceptQuotation($request)
    {
        $this->orderModel->where('id', $request->id)->update(['survey_status' => $this->surveyDone]);

        return $this->model->find($request->quotationId)->update(['status' => $this->quoteAcceptVendor]);
    }

    public function orderConfirm($request)
    {
        $order = $this->orderModel->find($request->orderId);
        $vendorId = $this->getUserInfo($request->auth_user_id)->vendor_id;

        $this->updatePointHistory($order->id, $vendorId, $this->orderPending, $this->orderConfirmed);
        $confirmPrice = $this->confirmPrice($order->id, $vendorId, $order->survey_status);

        $this->transactionModel->create([
            'reference_id' => $order->id,
            'service_id' => $this->serviceCategoryId,
            'customer_id' => $order->customer_id,
            'vendor_id' => $vendorId,
            'vendor_user_id' => $request->auth_user_id,
            'vehicle' => $request->vehicle,
            'man_power' => $request->manPower,
            'eta' => $request->arrivalTime,
            'status' => $this->orderConfirmed,
            'desire_time' => $request->estDuration,
            'price' => $confirmPrice,
        ]);

        $order->update(['vendor_id' => $this->getUserInfo($request->auth_user_id)->vendor_id, 'order_status' => config('enums.orderStatus.inProgress'), 'survey_status' => $order->survey_status == 0 ? 0 : config('enums.survey.done')]);
        $notiOrder = $this->orderModel->where('id', $request->orderId)->first();
        $this->customerNotificationService->sendConfirmOrderNoti($notiOrder, config('enums.notiCategoryId.electrical'));
    }

    public function getQuotationListByOrderId($id, $nextId)
    {
        $getAll = $this->model->where('order_id', $id)->where(function ($query) use ($nextId) {
            if ($nextId != 0) {
                $query->where('id', '<=', $nextId);
            }
        })->orderBy('id', 'DESC')->limit($this->perPage + 1)->get();
        $totalCount = $getAll->count();

        if ($totalCount > $this->perPage) {
            $this->nextId = $getAll[$this->perPage]->id;
            unset($getAll[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ['result' => $getAll, 'nextId' => $this->nextId];
    }

    // Validations

    public function isQuotationExist($request)
    {
        return $this->model->where('id', $request->quotationId)->where('order_id', $request->id)->where('vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)->where('status', $this->quoteAcceptOperator)->first() !== null;
    }

    public function checkAcceptedQuotationExist($request)
    {
        return $this->model->where('order_id', $request->orderId)->where('vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)->where('status', $this->quoteAcceptOperator)->first() !== null;
    }

    public function checkOrderCanConfirm($request, $isSurvey)
    {
        if ($isSurvey) {
            return $this->orderModel->where('id', $request->orderId)->where('order_status', $this->orderPending)->where('survey_status', $this->surveyDone)->where('vendor_id', 0)->first() !== null;
        } else {
            return $this->orderModel->where('id', $request->orderId)->where('order_status', $this->orderPending)->where('survey_status', $this->notSurvey)->where('vendor_id', 0)->first() !== null;
        }
    }

    public function transactionExists($request)
    {
        return $this->transactionModel->where('reference_id', $request->orderId)->first() !== null;
    }

    public function isQuotationAlreadyConfirmed($request)
    {
        return $this->orderModel->where('id', $request->id)->where('survey_status', $this->surveyDone)->where('order_status', config('enums.orderStatus.inProgress'))->where('vendor_id', 0)->first() !== null;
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
        return $this->serviceType->where('service_category_id', $this->serviceCategoryId)->where('id', $serviceTypeId)->first() !== null;
    }

    // Utlities

    public function generateQuotationCode()
    {
        $lastQuotation = $this->model->orderBy('quotation_code', 'desc')->first();
        if ($lastQuotation) {
            return $lastQuotation->quotation_code + 1;
        }

        return '1000';
    }

    public function updatePointHistory($orderId, $vendorId, $toCheckStatus, $orderStatus)
    {
        $pointHistory = $this->pointHistoryModel->where('order_status', $toCheckStatus)->where('order_id', $orderId)->first();

        if ($pointHistory) {
            $pointHistory->update([
                'order_status' => $orderStatus,
                'vendor_id' => $vendorId,
                'date' => now(),
            ]);
        }
    }

    public function confirmPrice($orderId, $vendorId, $survey_type)
    {
        $realPrice = 0;

        if ($survey_type == $this->notSurvey) {
            $electricalDetails = $this->electricalOrderDetails->where('order_id', $orderId)->get();

            foreach ($electricalDetails as $electricalDetail) {
                $servicePrice = $this->srvPriceModel->where('service_type_id', $electricalDetail->service_type_id)->where('vendor_id', $vendorId)->first();

                if (!$servicePrice) {
                    $servicePrice = 0;
                }

                $electricalDetail->update([
                    'price' => $servicePrice->price,
                    'total_price' => $electricalDetail->quantity * $servicePrice->price,
                ]);

                $realPrice += $electricalDetail->quantity * $servicePrice->price;
            }
        } else {
            $quotation = $this->model->where('order_id', $orderId)->where('vendor_id', $vendorId)->where('status', $this->quoteAcceptOperator)->first();
            $electricalDetails = $this->detailModel->where('quotation_id', $quotation->id)->get();
            foreach ($electricalDetails as $electricalDetail) {
                $realPrice += $electricalDetail->line_total;
            }
        }

        $finalPrice = $this->calculateDiscountPrice($realPrice, $orderId, $vendorId);

        $order = $this->orderModel->where('id', $orderId)->first();
        $order->update([
            'total_price' => $finalPrice,
        ]);

        return $finalPrice;
    }

    public function calculateDiscountPrice($realPrice, $orderId, $vendorId)
    {
        $finalPrice = 0;
        $getPoint = $this->pointHistoryModel->where('order_id', $orderId)->where('vendor_id', $vendorId)->
                    where('order_status', $this->orderConfirmed)->first();

        if (!$getPoint) {
            return $realPrice;
        } else {
            $finalPrice = $realPrice - ($getPoint->point * $this->pricePerPoint);
            $getPoint->update([
                'order_status' => $this->orderConfirmed,
                'vendor_id' => $vendorId,
                'date' => now(),
            ]);

            return $finalPrice;
        }
    }
}
