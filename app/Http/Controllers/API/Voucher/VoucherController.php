<?php

namespace App\Http\Controllers\API\Voucher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Voucher\VoucherCreateRequest;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\Voucher\VoucherService;

class VoucherController extends Controller
{
    public function __construct(VoucherService $voucherService, HttpResponseUtility $httpResponseUtility)
    {
        $this->voucherService = $voucherService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function storeVoucher(VoucherCreateRequest $request)
    {
        
        return $this->voucherService->storeVoucher($request);
        
        // return response()->json($request);
    }
}
