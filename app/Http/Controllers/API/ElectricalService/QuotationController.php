<?php

namespace App\Http\Controllers\API\ElectricalService;

use App\Http\Controllers\Controller;
use App\Http\Requests\ElectricalService\OrderConfirmRequest;
use App\Http\Requests\ElectricalService\QuotationCreateRequest;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\ElectricalService\QuotationService;
use Illuminate\Http\Request;
use App\Http\Resources\ElectricalService\QuotationListResource;
use App\Http\Resources\ElectricalService\QuotationDetailResource;
use App\Http\Resources\ElectricalService\SurveyInformationListResourceCollection;
use App\Http\Resources\ElectricalService\SurveyInformationResource;
use App\Http\Resources\ElectricalService\QuotationListByOrderResource;

class QuotationController extends Controller
{
    public function __construct(QuotationService $quotationService, HttpResponseUtility $httpResponseUtility)
    {
        $this->quotationService = $quotationService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function index(Request $request)
    {
        $data = $this->quotationService->getQuotationList($request->auth_user_id);
        return $this->httpResponseUtility->successResponse(QuotationListResource::collection($data));
    }
    
    public function surveyList(Request $request)
    {
        $data = $this->quotationService->getsurveyList($request);
        return $this->httpResponseUtility->successResponse(new SurveyInformationListResourceCollection($data, null));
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
        $data = $this->quotationService->getQuotationListByOrderId($request->auth_user_id, $id);
        return $this->httpResponseUtility->successResponse(QuotationListByOrderResource::collection($data));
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
