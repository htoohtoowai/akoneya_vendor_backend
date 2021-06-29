<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Service\ServiceCategory;

class ServiceAreaTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->serviceCategory = $this->createServiceCategory();
    }
    public function createServiceCategory()
    {
        return  ServiceCategory::create([
            'name' => 'Aircon service',
        ]);
    }
    public function testSuccessCreateServiceArea()
    {
        $requestBody = [
            "zoneId"=>config('mock_data.zoneId'),
            "townshipId"=>config('mock_data.townshipId'),
            ];
        $response = $this->json('POST', 'api/services/'.$this->serviceCategory->id.'/areas', $requestBody, $this->headers);
        dd($response);
        $response->assertCreated();
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }
}
