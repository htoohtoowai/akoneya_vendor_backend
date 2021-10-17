<?php

namespace App\Http\Controllers\API\HouseKeeping;

use App\Http\Controllers\Controller;
use App\Http\Requests\Housekeeping\OrderConfirmRequest;
use App\Http\Requests\Housekeeping\QuotationCreateRequest;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\HouseKeeping\QuotationService;
use Illuminate\Http\Request;
use App\Http\Resources\HouseKeeping\QuotationListResource;
use App\Http\Resources\HouseKeeping\QuotationDetailResource;
use App\Http\Resources\HouseKeeping\SurveyInformationListResourceCollection;
use App\Http\Resources\HouseKeeping\SurveyInformationResource;
use App\Http\Resources\HouseKeeping\QuotationListResourceCollection;
use App\Http\Resources\HouseKeeping\QuotationListByOrderResourceCollection;

class QuotationController extends Controller
{
    public function __construct(QuotationService $quotationService, HttpResponseUtility $httpResponseUtility)
    {
        $this->quotationService = $quotationService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function index(Request $request)
    {
        $data = $this->quotationService->getList($request->auth_user_id,$request->nextId);
        return $this->httpResponseUtility->successResponse(new QuotationListResourceCollection($data['result'], $data['nextId']));
    }

    public function show(Request $request, $id)
    {
        return $this->httpResponseUtility->successResponse(new QuotationDetailResource($this->quotationService->detail($request->auth_user_id, $id)));
    }

    public function create(QuotationCreateRequest $request)
    {
        $this->quotationService->create($request);
        return $this->httpResponseUtility->createResponse();
    }
    
    public function getQuotationListByOrderId(Request $request, $id)
    {
        $data = $this->quotationService->getQuotationListByOrderId($request->auth_user_id, $id,$request->nextId);
        return $this->httpResponseUtility->successResponse(new QuotationListByOrderResourceCollection($data['result'],$data['nextId']));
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
}
