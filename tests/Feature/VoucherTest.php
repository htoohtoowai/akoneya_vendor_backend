<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Vouchers\VoucherMaster;
use App\Models\Vouchers\VoucherDetail;

class VoucherTest extends TestCase
{
    public function testSuccessRecreateVoucher()
    {
        $requestBody = [
            "orderId"=>131,
            "oldVoucherId"=>5,
            "discountPercent"=>null,
            "discountAmount"=>config('mock_data.voucherInfo.discountAmount'),
            "remark"=>config('mock_data.remark'),
            "sign"=>null,
            "details"=>[
                [
                "serviceTypeId" => config('mock_data.voucherInfo.serviceTypeIdOne'),
                 "isFreeText" => false,
                 "description"=>null,
                 "isFoc"=>false,
                 "price"=>config('mock_data.voucherInfo.price'),
                 "qty"=>config('mock_data.voucherInfo.qty'),
                 "discountPercent"=>null,
                 "discountAmount"=>config('mock_data.voucherInfo.discountAmount'),
                ],
                [
                "serviceTypeId" => config('mock_data.voucherInfo.serviceTypeIdTwo'),
                 "isFreeText" => false,
                 "description"=>null,
                 "isFoc"=>false,
                 "price"=>config('mock_data.voucherInfo.price'),
                 "qty"=>config('mock_data.voucherInfo.qty'),
                 "discountPercent"=>config('mock_data.voucherInfo.discountPercent'),
                 "discountAmount"=>null,
                ],
                [
                "serviceTypeId" => null,
                "isFreeText" => true,
                "description"=>config('mock_data.voucherInfo.description'),
                "isFoc"=>false,
                "price"=>config('mock_data.voucherInfo.price'),
                "qty"=>config('mock_data.voucherInfo.qty'),
                "discountPercent"=>config('mock_data.voucherInfo.discountPercent'),
                "discountAmount"=>null,
                ],
             ]
            ];
        $response = $this->json('POST', 'api/voucher', $requestBody, $this->headers);
        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }
}
