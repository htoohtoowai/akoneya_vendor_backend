<?php

namespace Tests;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use App\User;
use App\PersonalInformation;
use JWTAuth;
use App\Models\Service\ServiceCategory;
use App\Models\Service\ServiceType;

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

    public function createServiceCategory()
    {
        return ServiceCategory::create([
            'name' => config('mock_data.serviceCategoryName'),   
        ]);
    }

    public function createServiceType($categoryId)
    {
        return ServiceType::create([
            'service_category_id' => $categoryId,
            'service_name' => config('mock_data.serviceTypeName'),   
        ]);
    }

    public function successJson($resultJson, $statusCode, $message)
    {
        return [
            "result" => $resultJson,
            "statusCode" => $statusCode,
            "message" =>  $message
        ];
    }

    public function updateJsonStructure()
    {
        return [
            "statusCode" => config('http_status.success'),
            "message" =>  config('message.updateSuccessMsg')
        ];
    }

    public function badRequestMessageJsonStructure()
    {
        return [
            "statusCode" => config('http_status.badRequest'),
            "message" => config('message.notFoundMsg')
        ];
    }

    public function badRequestJsonStructure()
    {
        return [
            "result" => null,
            "statusCode" => config('http_status.badRequest'),
        ];
        $this->setUaaAuthHttpFake();
    }
}
