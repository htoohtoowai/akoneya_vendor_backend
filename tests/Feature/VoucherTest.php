<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Vouchers\VoucherMaster;
use App\Models\Vouchers\VoucherDetail;

class VoucherTest extends TestCase
{
    public function SuccessRecreateVoucher()
    {
        $requestBody = [
            "orderId"=>131,
            "oldVoucherId"=>5,
            "discountPercent"=>"",
            "discountAmount"=>2000,
            "remark"=>"Data Prepare",
            "sign"=>null,
            "details"=>[
                [
                "serviceTypeId" => 4,
                 "isFreeText" => false,
                 "description"=>"",
                 "isFoc"=>false,
                 "price"=>5000,
                 "qty"=>5,
                 "discountPercent"=> "",
                 "discountAmount"=>2000
                ],
                [
                "serviceTypeId" => 5,
                 "isFreeText" => true,
                 "description"=>"Testing",
                 "isFoc"=>false,
                 "price"=>5000,
                 "qty"=>5,
                 "discountPercent"=> "",
                 "discountAmount"=>2000
                ]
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
