<?php

namespace Tests;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use App\User;
use App\PersonalInformation;
use JWTAuth;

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
        $this->user = $this->createUser();
        $this->personalInfo = $this->createPersonalInfo($this->user);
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

    public function createUser()
    {
        return User::create([
            'name' => config('mock_data.name'),
            'email' => config('mock_data.email'),
            'login_type' => config('mock_data.emailLoginType'),
            'active_status' => "active",
            'password' => bcrypt(config('mock_data.password'))
        ]);
    }

    public function createPersonalInfo($user)
    {
        return  PersonalInformation::create([
            'client_user_id' => $user->id,
            'name' => $user->name,
            'phone' => config('mock_data.phone'),
            'image' => config('mock_data.fakeProfile'),
            'email' => config('mock_data.email'),
            'gender' => config('mock_data.gender'),
            'date_of_birth' => config('mock_data.dateOfBirth'),
            'bio' => config('mock_data.bio'),
            'address' => config('mock_data.address'),
        ]);
    }

    public function createVendorUser()
    {
        return VendorUser::create([
            'vendor_id' => 1,
            'name' => config('mock_data.name'),
            'login_type' => 'email',
            'point' => 1000,
            'profile_image' => null,
            'email' => config('mock_data.email'),
            'phone' => config('mock_data.phone'),
            'password'=> bcrypt(config('mock_data.password')),
            'status' => 1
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
