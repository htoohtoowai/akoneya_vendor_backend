<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class VendorUserTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->vendorUser = $this->createVendorUser();
    }
    public function testVendorUser()
    {
        $response = $this->get("/api/v1.0/airConServices/airConPowers", $this->headers);
        $response->createVendorUser();
        $response->assertJson([
            "result" => null,
            "statusCode" => config('http_status.created'),
            "message" => config('message.saveSuccessMsg')
        ]);
    }
}
