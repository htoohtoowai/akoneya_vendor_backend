<?php

namespace App\Http\Controllers\API\PlumbingService;

use App\Http\Controllers\Controller;
use App\Http\Requests\PlumbingService\OrderConfirmRequest;
use App\Http\Requests\PlumbingService\QuotationCreateRequest;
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
