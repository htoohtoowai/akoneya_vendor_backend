<?php

namespace Tests\Feature;
use Tests\TestCase;

class AuthTest extends TestCase
{

    public function setUp(): void
    {
        parent::setUp();
    }

    // public function testLoginWithEmailSuccessfully()
    // {  
    //     $requestBody = [
    //         "loginType"=> "email",
    //         "phoneOrEmail"=>"vendor@gmail.com",
    //         "password"=>"222222",
    //         "deviceId"=> "33333333",
    //         "deviceToken"=> "v1231231232341234",
    //         "deviceOsType"=> "ios"
    //     ];

    //     $response = $this->json('POST', 'api/login', $requestBody, []);
        
    //     $response->assertOk();

    //     $response->assertJson($this->successJson(
    //         [
    //             "user"=>[
    //                 "id"=>1,
    //                 "name"=>"Vendor User",
    //                 "profile"=>"http://media1.tamrontech.com/assets/uaa/profile/fake-profile.png",
    //                 "loginType"=>"email",
    //                 "email"=>"vendoruser1@gmail.com",
    //                 "phone"=>"",
    //                 "vendorId"=>1,
    //                 "vendorName"=>"Chan Chan in Hlaing Chan Chan in Hlaing Chan Chan in Hlaing",
    //                 "isIndividual"=>false
    //             ],
    //             "accessToken"=>""
    //         ],
    //         $this->successStatusCode,
    //         $this->successMsg
    //     ));
    // }

    // public function testUpdateOrInsertDeviceTokenSuccessfully()
    // {
    //     $requestBody = [
    //         "deviceId"=>"33333333",
    //         "deviceToken"=>"1231231232341234",
    //         "deviceOsType"=>"ios"
    //     ];

    //     $response = $this->json('POST', 'api/deviceToken',  $requestBody, $this->headers);
        
    //     $response->assertOk();

    //     $response->assertJson($this->successJson(
    //         null,
    //         $this->successStatusCode,
    //         trans('message.successMsg')
    //     ));
    // }

    // public function testChangePasswordSuccessfully()
    // {

    //     $requestBody = [
    //         "currentPassword"=> "email12345",
    //         "newPassword"=> "email12345",
    //         "confirmNewPassword"=> "email12345"
    //     ];

    //     $response = $this->json('POST', 'api/changePassword', $requestBody, $this->headers);
        
    //     $response->assertOk();

    //     $response->assertJson($this->successJson(
    //         null,
    //         $this->successStatusCode,
    //         trans('message.successChangePassword')
    //     ));
    // }

    // public function testProfileSuccessfully()
    // {
    //     $response = $this->json('GET', 'api/profile', [], $this->headers);
        
    //     $response->assertOk();

    //     $response->assertJson($this->successJson(
    //         [
    //             "vendorUserInfo"=> [
    //                 "id"=> 1,
    //                 "name"=> "Vendor User",
    //                 "email"=> "vendoruser1@gmail.com",
    //                 "phone"=> null
    //             ],
    //             "vendorInfo"=> [
    //                 "id"=> 1,
    //                 "remainingPoint"=> "1000",
    //                 "name"=> "Chan Chan in Hlaing",
    //                 "email"=> "vendorInfo@gmail.com",
    //                 "phone"=> "09234324",
    //                 "address"=> "Hlaing"
    //             ]
    //         ],
    //         $this->successStatusCode,
    //         $this->successMsg
    //     ));
    // }
}
