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
use App\Models\Vouchers\VoucherMaster;
use App\Customer;
use App\PersonalInformation;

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
        $this->customer = $this->createCustomer();
        $this->createPersonalInfo = $this->createPersonalInfo($this->customer);
        $this->token = JWTAuth::fromUser($this->user);
        $this->headers = ['Accept' => 'application/json','Authorization' => "Bearer $this->token"];
        $this->setUaaAuthHttpFake();
        $this->customer = $this->createCustomer();
        $this->createPersonalInfo = $this->createPersonalInfo($this->customer);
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


    public function createCustomer()
    {
        return Customer::create([
            'name' => config('mock_data.name'),
            'email' => config('mock_data.email'),
            'login_type' => config('mock_data.emailLoginType'),
            'active_status' => "active",
            'password' => bcrypt(config('mock_data.password'))
        ]);
    }

    public function createPersonalInfo($customer)
    {
        return  PersonalInformation::create([
            'client_user_id' => $customer->id,
            'name' => $customer->name,
            'phone' => config('mock_data.phone'),
            'image' => config('mock_data.fakeProfile'),
            'email' => config('mock_data.email'),
            'gender' => config('mock_data.gender'),
            'date_of_birth' => config('mock_data.dateOfBirth'),
            'bio' => config('mock_data.bio'),
            'address' => config('mock_data.address'),
        ]);
    }
    
    // public function createVoucher()
    // {
    //     return VoucherMaster::create([
    //         'voucher_code'=> $thi // $response = $this->get('/');

        // $respos->generateVoucherCode(),
    //         'order_id'=> $request->orderId,
    //         'customer_id' => $order->customer_id,
    //         'vendor_id' =>$order->vendor_id,
    //         'total_price'=> 0,
    //         'discount_percent' => $request->discountPercent,
    //         'discount_amount' => $request->discountAmount,
    //         'net_amount'=> 0,
    //         'status' => 0,
    //         'date' => date('Y-m-d H:i:s'),
    //         'remark' => $request->remark
    //     ]);
    // }
}
