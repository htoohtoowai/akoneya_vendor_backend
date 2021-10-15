<?php

namespace App\Http\Controllers\API\ElectricalService;

use App\Http\Controllers\Controller;
use App\Http\Requests\ElectricalService\OrderConfirmRequest;
use App\Http\Requests\ElectricalService\QuotationCreateRequest;
use App\Http\Resources\ElectricalService\QuotationDetailResource;
use App\Http\Resources\ElectricalService\QuotationListByOrderResourceCollection;
use App\Http\Resources\ElectricalService\QuotationListResourceCollection;
use App\Http\Resources\ElectricalService\SurveyInformationListResourceCollection;
use App\Http\Resources\ElectricalService\SurveyInformationResource;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\ElectricalService\QuotationService;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    public function __construct(QuotationService $quotationService, HttpResponseUtility $httpResponseUtility)
    {
        $this->quotationService = $quotationService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function index(Request $request)
    {
        $data = $this->quotationService->getQuotationList($request->auth_user_id, $request->nextId);

        return $this->httpResponseUtility->successResponse(new QuotationListResourceCollection($data['result'], $data['nextId']));
    }

    public function surveyList(Request $request)
    {
        $data = $this->quotationService->getsurveyList($request);

        return $this->httpResponseUtility->successResponse(new SurveyInformationListResourceCollection($data['result'], $data['nextId']));
    }

    public function surveyInformations(Request $request)
    {
        $data = $this->quotationService->getSurveyInformations($request);

        return $this->httpResponseUtility->successResponse(new SurveyInformationResource($data));
    }

    public function create(QuotationCreateRequest $request)
    {
        $this->quotationService->create($request);

        return $this->httpResponseUtility->createResponse();
    }

    public function getQuotationListByOrderId(Request $request, $id)
    {
        $data = $this->quotationService->getQuotationListByOrderId($request->auth_user_id, $id, $request->nextId);

        return $this->httpResponseUtility->successResponse(new QuotationListByOrderResourceCollection($data['result'], $data['nextId']));
    }

    public function details(Request $request, $id)
    {
        return $this->httpResponseUtility->successResponse(new QuotationDetailResource($this->quotationService->detail($request->auth_user_id, $id)));
    }

    public function accept(Request $request)
    {
        $this->quotationService->acceptQuotation($request);

        return $this->httpResponseUtility->successResponse();
    }

    public function confirm(OrderConfirmRequest $request)
    {
        $this->quotationService->orderConfirm($request);

        return $this->httpResponseUtility->successResponse();
    }
}
