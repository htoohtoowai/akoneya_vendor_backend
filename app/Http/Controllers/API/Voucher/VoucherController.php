<?php

namespace App\Http\Controllers\API\Voucher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Voucher\VoucherRecreateRequest;
use App\Http\Resources\Voucher\VoucherDetailResource;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\Voucher\VoucherService;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function __construct(VoucherService $voucherService, HttpResponseUtility $httpResponseUtility)
    {
        $this->voucherService = $voucherService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function vocherRecreate(VoucherRecreateRequest $request)
    {
        $data = $this->voucherService->vocherRecreate($request);

        if (!$data) {
            return $this->httpResponseUtility->badRequestResponse();
        }

        return $this->httpResponseUtility->successResponse();
    }

    public function voucherDetail($voucherId, Request $request)
    {
        $voucherInfo = $this->voucherService->voucherDetail($voucherId, $request);

        return $this->httpResponseUtility->successResponse(new VoucherDetailResource($voucherInfo));
    }
}
