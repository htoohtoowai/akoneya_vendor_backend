<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ServiceCategoryTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->serviceCategory = $this->createServiceCategory();
    }

    public function testGetServiceCategoryListSuccessfully()
    {
        $response = $this->get("/api/serviceCategory",$this->headers);
        $response->assertOk();
        $response->assertJson($this->successJson(
                [
                    [
                        "id" => $this->serviceCategory->id,
                        "name" => $this->serviceCategory->name,
                    ]
                ],
                $this->successStatusCode,
                $this->successMsg
        ));
    }
}
