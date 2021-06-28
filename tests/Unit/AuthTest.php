<?php

namespace Tests\Feature;
use Tests\TestCase;

class AuthTest extends TestCase
{
    private $jobType;
    private $job;
    private $zones;

    public function setUp(): void
    {
        parent::setUp();
        $this->zones = config('zones.zoneSelections');
    }


    public function testLoginWithEmailSuccessfully()
    {
        $response = $this->json('GET', 'api/v1.0/jobs?nextId=0', [], $this->headers);
        
        $response->assertOk();

        $response->assertJson($this->successJson(
            [
                "data" =>[
                    [
                        "id" => $this->job->id,
                        "userId"=> $this->user->id,
                        "title" => $this->job->title,
                        "salary" => $this->job->salary,
                        "companyName" => $this->job->company_name,
                        "photo" => getFileUrlFromAkoneyaMedia($this->job->photo),
                        "location" => $this->zones[$this->job->zone_id]['name'],
                        "isSaved" => false,
                        "createdAt" => strTo24hrFormat($this->job->created_at)
                    ]
                ],
                "pagination" => [
                    "nextId" => null
                ]
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    public function testUpdateOrInsertDeviceTokenSuccessfully()
    {
        $requestBody = [
            "deviceId"=>"33333333",
            "deviceToken"=>"1231231232341234",
            "deviceOsType"=>"ios"
        ];

        $response = $this->json('POST', 'api/deviceToken',  $requestBody, $this->headers);
        
        $response->assertOk();

        $response->assertJson($this->successJson(
            null,
            $this->successStatusCode,
            trans('message.successMsg')
        ));
    }

    public function testChangePasswordSuccessfully()
    {

        $requestBody = [
            "currentPassword"=> "email12345",
            "newPassword"=> "email12345",
            "confirmNewPassword"=> "email12345"
        ];

        $response = $this->json('POST', 'api/changePassword', $requestBody, $this->headers);
        
        $response->assertOk();

        $response->assertJson($this->successJson(
            null,
            $this->successStatusCode,
            trans('message.successChangePassword')
        ));
    }

    public function testProfileSuccessfully()
    {
        $response = $this->json('GET', 'api/profile', [], $this->headers);
        
        $response->assertOk();

        $response->assertJson($this->successJson(
            [
                "vendorUserInfo"=> [
                    "id"=> 1,
                    "name"=> "Vendor User",
                    "email"=> "vendoruser1@gmail.com",
                    "phone"=> null
                ],
                "vendorInfo"=> [
                    "id"=> 1,
                    "remainingPoint"=> "1000",
                    "name"=> "Chan Chan in Hlaing",
                    "email"=> "vendorInfo@gmail.com",
                    "phone"=> "09234324",
                    "address"=> "Hlaing"
                ]
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }
}
