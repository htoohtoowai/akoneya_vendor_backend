<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Township;

class ServiceAreaTest extends TestCase
{
    public function testSuccessCreateServiceArea()
    {
        $this->createVendorAvailableService($this->vendorInfo->id, $this->serviceCategory->id);
        $requestBody = [
            "zoneId"=>config('zones.zoneSelections.1.id'),
            "townshipId"=>$this->township->id,
            ];
        $response = $this->json('POST', 'api/services/'.$this->serviceCategory->id.'/areas', $requestBody, $this->headers);
        $response->assertJson(
            $this->successJson(
                null,
                $this->createStatusCode,
                $this->createSuccessMsg
            )
        );
    }

    public function testSuccessUpdateServiceArea()
    {
        $this->createVendorAvailableService($this->vendorInfo->id, $this->serviceCategory->id);
        $this->serviceArea = $this->createServiceArea();
        $requestBody = [
            "zoneId"=>config('mock_data.zoneId'),
            "townshipId"=>1,
            ];
        $response = $this->json('PUT', 'api/services/'.$this->serviceCategory->id.'/areas'.'/'.$this->serviceArea->id, $requestBody, $this->headers);
        dd($response);
        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                null,
                $this->createStatusCode,
                $this->createSuccessMsg
            )
        );
    }
}
