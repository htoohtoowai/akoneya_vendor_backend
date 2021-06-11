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

    public function vocherRecreate(VoucherCreateRequest $request)
    {
        $data = $this->voucherService->vocherRecreate($request);
        if (!$data) {
            return $this->httpResponseUtility->badRequestResponse();
        }
        return $this->httpResponseUtility->successResponse();
    }

    public function vocherCancel($id)
    {
        if (!$this->voucherService->vocherCancel($id)) {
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
