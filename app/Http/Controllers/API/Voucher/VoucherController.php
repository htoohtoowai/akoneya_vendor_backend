<?php

namespace App\Http\Controllers\API\Voucher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Voucher\VoucherCreateRequest;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\Voucher\VoucherService;
use App\Http\Resources\Voucher\VoucherDetailResource;

class VoucherController extends Controller
{
    public function __construct(VoucherService $voucherService, HttpResponseUtility $httpResponseUtility)
    {
        $this->voucherService = $voucherService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function storeVoucher(VoucherCreateRequest $request)
    {
        $data = $this->voucherService->storeVoucher($request);
        return response()->json($data);
    }

    public function voucherDetail($voucherId, Request $request)
    {
        $voucherInfo = $this->voucherService->voucherDetail($voucherId, $request);
        return $this->httpResponseUtility->successResponse(new VoucherDetailResource($voucherInfo));
    }
}
