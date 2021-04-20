<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ServiceTypeTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->serviceCategory = $this->createServiceCategory();
        $this->serviceType = $this->createServiceType($this->serviceCategory->id);
    }

    public function testGetServiceTypeListSuccessfully()
    {
        $serviceCtgId = $this->serviceCategory->id;
        $response = $this->get("/api/serviceCategory/$serviceCtgId/serviceType",$this->headers);
        $response->assertOk();
        $response->assertJson($this->successJson(
                [
                    [
                        "id" => $this->serviceType->id,
                        "name" => $this->serviceType->service_name,
                    ]
                ],
                $this->successStatusCode,
                $this->successMsg
        ));
    }

}
