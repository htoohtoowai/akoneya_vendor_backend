<?php

namespace App\Http\Controllers\API\PlumbingService;

use App\Http\Controllers\Controller;
use App\Http\Requests\PlumbingService\OrderConfirmRequest;
use App\Http\Requests\PlumbingService\QuotationCreateRequest;
use App\Http\Resources\PlumbingService\QuotationDetailResource;
use App\Http\Resources\PlumbingService\SurveyInformationResource;
use App\Http\Resources\PlumbingService\SurveyInformationListResourceCollection;
use App\Http\Resources\QuotationListResourceCollection;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\PlumbingService\QuotationService;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    public function __construct(QuotationService $quotationService, HttpResponseUtility $httpResponseUtility)
    {
        $this->quotationService = $quotationService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function create(QuotationCreateRequest $request)
    {
        $this->quotationService->create($request);
        return $this->httpResponseUtility->createResponse();
    }


    public function confirm(OrderConfirmRequest $request)
    {
        $this->quotationService->orderConfirm($request);
        return $this->httpResponseUtility->successResponse();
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

    public function quotationList(Request $request)
    {
        $data = $this->quotationService->getQuotationList($request->auth_user_id, $request->nextId);
        return $this->httpResponseUtility->successResponse(new QuotationListResourceCollection($data['result'], $data['nextId']));
    }

    public function quotationHistory(Request $request)
    {
        $data = $this->quotationService->getQuotationHistory($request);
        return $this->httpResponseUtility->successResponse(new QuotationListResourceCollection($data['result'], $data['nextId']));
    }

    public function getQuotation(Request $request, $id)
    {
        $data = $this->quotationService->detail($request->auth_user_id, $id);
        return $this->httpResponseUtility->successResponse(new QuotationDetailResource($data));
    }
}
