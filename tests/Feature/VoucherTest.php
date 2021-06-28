<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class VoucherTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
    }

    public function successCreateVoucher()
    {
        $requestBody = ["orderId"=>161,
                        "oldVoucherId"=>91,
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
        $response->assertCreated();
        $response->assertJson($this->successJson(
            [
               [
                  
                ]
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }
}
