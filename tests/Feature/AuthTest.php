<?php

namespace Tests\Feature;
use Tests\TestCase;

class AuthTest extends TestCase
{

    public function setUp(): void
    {
        parent::setUp();
    }

    public function testLoginWithEmailSuccessfully()
    {  
        $requestBody = [
            "loginType"=> "email",
            "phoneOrEmail"=>config('mock_data.email'),
            "password"=>config('mock_data.password'),
            "deviceId"=> config('mock_data.deviceId'),
            "deviceToken"=> config('mock_data.deviceToken'),
            "deviceOsType"=> "ios"
        ];

        $response = $this->json('POST', 'api/login', $requestBody, []);
        
        $response->assertOk();

        $response->assertJson($this->successJson(
            [
                "user"=>[
                    "id"=>1,
                    "name"=>config('mock_data.name'),
                    "profile"=>getFileUrlFromAkoneyaMedia(config('mock_data.fakeProfile')),
                    "loginType"=>"email",
                    "email"=>config('mock_data.email'),
                    "phone"=>config('mock_data.phone'),
                    "vendorId"=>1,
                    "vendorName"=>config('mock_data.vendorInfo.name'),
                    "isIndividual"=>false
                ],
            ],
            $this->successStatusCode,
            trans('message.successMsg')
        ));
    }

    public function testFailedForLoginWithEmail()
    {  
        $requestBody = [
            "loginType"=> "email",
            "phoneOrEmail"=>config('mock_data.unknownEmail'),
            "password"=>config('mock_data.password'),
            "deviceId"=> config('mock_data.deviceId'),
            "deviceToken"=> config('mock_data.deviceToken'),
            "deviceOsType"=> "ios"
        ];

        $response = $this->json('POST', 'api/login', $requestBody, []);
        
        $response->assertOk();

        $response->assertJson($this->successJson(
            null,
            $this->successStatusCode,
            trans('message.incorrectAccess')
        ));
    }


    public function testUpdateOrInsertDeviceTokenSuccessfully()
    {
        $requestBody = [
            "deviceId"=>config('mock_data.deviceId'),
            "deviceToken"=>config('mock_data.updateDeviceToken'),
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
            "currentPassword"=> config('mock_data.password'),
            "newPassword"=> config('mock_data.newPassword'),
            "confirmNewPassword"=> config('mock_data.newPassword')
        ];

        $response = $this->json('POST', 'api/changePassword', $requestBody, $this->headers);
        
        $response->assertOk();

        $response->assertJson($this->successJson(
            null,
            $this->successStatusCode,
            trans('message.successChangePassword')
        ));
    }

    public function testFailedForChangePassword()
    {

        $requestBody = [
            "currentPassword"=> config('mock_data.newPassword'),
            "newPassword"=> config('mock_data.newPassword'),
            "confirmNewPassword"=> config('mock_data.newPassword')
        ];

        $response = $this->json('POST', 'api/changePassword', $requestBody, $this->headers);

        $response->assertJson($this->successJson(
            null,
            $this->badRequestStatusCode,
            trans('message.currentPasswordFail')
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
                    "name"=>  config('mock_data.name'),
                    "email"=>  config('mock_data.email'),
                    "phone"=>  config('mock_data.phone')
                ],
                "vendorInfo"=> [
                    "id"=> 1,
                    "remainingPoint"=> "1000",
                    "name"=> config('mock_data.vendorInfo.name'),
                    "email"=> config('mock_data.vendorInfo.email'),
                    "phone"=> config('mock_data.vendorInfo.phone'),
                    "address"=> config('mock_data.vendorInfo.address'),
                ]
            ],
            $this->successStatusCode,
            trans('message.successMsg')
        ));
    }
}
