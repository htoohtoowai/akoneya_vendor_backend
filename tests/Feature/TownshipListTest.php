<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Township;

class TownshipListTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
    }

    public function testGetTownshipListByZoneIdSuccessfully()
    {
        $township = Township::where('zone_id', config('mock_data.zoneId'))->first();

        $response = $this->get('api/zones/'.config('mock_data.zoneId').'/townships', $this->headers);

        $response->assertOk();
 
        $response->assertJson($this->successJson(
            [
                [
                    "id" => $township->id,
                    "name"=> $township->township_name
                ]
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    public function testGetTownshipListByZoneIdFailed_WhenZoneIdIsInvalid()
    {
        $township = Township::where('zone_id', config('mock_data.zoneId'))->first();

        $response = $this->get('api/zones/16/townships', $this->headers);
        
        $response->assertOk();
 
        $response->assertJson($this->successJson([],$this->successStatusCode,$this->successMsg ));
    }
}
