<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ZoneTest extends TestCase
{
    public function testGetZoneListSuccessfully()
    {
        $response = $this->get('api/zones', $this->headers);
        
        $response->assertOk();

        $response->assertJson($this->successJson(
            [
                [
                    "id" => config('zones.zoneSelections.1.id'),
                    "name" => config('zones.zoneSelections.1.name')
                ],
                [
                    "id" => config('zones.zoneSelections.2.id'),
                    "name" => config('zones.zoneSelections.2.name')
                ],
                [
                    "id" => config('zones.zoneSelections.3.id'),
                    "name" => config('zones.zoneSelections.3.name')
                ]
                    //...more Zone list order by name
            ], $this->successStatusCode, $this->successMsg));
    }
}
