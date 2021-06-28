<?php

namespace Tests;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use App\User;
use JWTAuth;
use App\Models\Vendors\VendorGroup;
use App\Models\Vendors\VendorInformation;
use App\Models\VendorDeviceToken;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication, DatabaseMigrations;
    
    public function setUp(): void
    {
        parent::setUp();
        $this->successStatusCode = config('http_status.success');
        $this->createStatusCode = config('http_status.created');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = trans('message.successMsg');
        $this->notFoundMsg = trans('message.notFoundMsg');
        $this->deletedMsg = trans('message.deleteSuccessMsg');
        $this->vendorGroup = $this->createVendorGroup();
        $this->vendorInfo = $this->createVendorInformation($this->vendorGroup->id);
        $this->user = $this->createUser($this->vendorInfo->id);
        $this->vendorDeviceTokens = $this->createVendorDeviceTokens($this->user->id);

        $this->token = JWTAuth::fromUser($this->user);
        $this->headers = ['Accept' => 'application/json','Authorization' => "Bearer $this->token"];
        $this->setUaaAuthHttpFake();
    }

    public function setUaaAuthHttpFake()
    {
        Http::fake([
            // Stub a JSON response for UAA Service Authenticate endpoint
            config('services.uaa_auth_service.url') => Http::response([
                'result' => [
                    'user' => [
                        'id' => 1
                    ]
                ],
                'statusCode' => 200,
                'message' => 'Success.'
            ], 200, ['Headers'])
        ]);
    }

    public function createVendorGroup()
    {
        return VendorGroup::create([
        'name' => 'Air Cleaner'
        ]);
    }

    public function createVendorInformation($vendorGroupId)
    {
        return VendorInformation::create([
            'name' => 'Chan Chan in Hlaing',
            'vendor_group_id' => $vendorGroupId,
            'business_id' => 'Demo Vendor',
            'business_logo' => config('mock_data.fakeProfile'),
            'license_photo' =>config('mock_data.fakeProfile'),
            'warranty' => '2',
            'email' => 'vendor@gmail.com',
            'phone' => '09234324',
            'address' => 'Hlaing',
        ]);
    }

    public function createUser($vendorInfoId)
    {
        return User::create([
                'vendor_id' => $vendorInfoId,
                'name' => config('mock_data.name'),
                'login_type' => 'email',
                'point' => 1000,
                'profile_image'=>config('mock_data.fakeProfile'),
                'email' => config('mock_data.email'),
                'phone' => config('mock_data.phone'),
                'password'=> bcrypt(config('mock_data.password')),
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now()
                ]);
    }

    public function createVendorDeviceTokens($vendorUserId)
    {
        VendorDeviceToken::create([
        'vendor_user_id' => $vendorUserId,
        'device_id' => '33333333',
        'device_token' => 'v1231231232341234',
        'device_os_type' => 'ios',
        'last_actived_at' => now(),
        ]);
    }

    public function successJson($result, $statusCode, $message)
    {
        return [
            "result" => $result,
            "statusCode" => $statusCode,
            "message" =>  $message
        ];
    }

    public function failedJson()
    {
        return [
            "result" => null,
            "statusCode" => $this->badRequestStatusCode,
            "message" =>  $this->notFoundMsg
        ];
    }

    public function failedJsonForValidation()
    {
        return [
            "result" => null,
            "statusCode" => $this->badRequestStatusCode,
        ];
    }
}
