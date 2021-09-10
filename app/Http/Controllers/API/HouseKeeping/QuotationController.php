<?php

namespace App\Http\Controllers\API\HouseKeeping;

use App\Http\Controllers\Controller;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\HouseKeeping\QuotationService;
use Illuminate\Http\Request;
use App\Http\Resources\QuotationListResource;

class QuotationController extends Controller
{
    public function __construct(QuotationService $quotationService, HttpResponseUtility $httpResponseUtility)
    {
        $this->quotationService = $quotationService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function index(Request $request, $id)
    {
        $data = $this->quotationService->getList($request->auth_user_id, $id);
        return $this->httpResponseUtility->successResponse(QuotationListResource::collection($data));
    }
    public function show(Request $request, $id)
    {
        return $this->httpResponseUtility->successResponse(new QuotationDetailResource($this->quotationService->voucherDetail($request->auth_id, $request)));
    }
}
