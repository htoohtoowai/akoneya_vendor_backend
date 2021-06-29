<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ServiceAreaTest extends TestCase
{
    public function testSuccessCreateServiceArea()
    {
        $this->createVendorAvailableService($this->vendorInfo->id, $this->serviceCategory->id);
        $requestBody = [
            "zoneId"=>config('mock_data.zoneId'),
            "townshipId"=>$this->township->id,
            ];
        $response = $this->json('POST', 'api/services/'.$this->serviceCategory->id.'/areas', $requestBody, $this->headers);
        $response->assertCreated();
        $response->assertJson(
            $this->successJson(
                null,
                $this->createStatusCode,
                $this->createSuccessMsg
            )
        );
    }
}
