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
use App\Models\Vouchers\VoucherDetail;
use App\Customer;
use App\PersonalInformation;
use App\Models\Vendors\VendorAvaliableService;
use App\Models\Service\SubServiceCategory;
use App\Models\Service\ServiceType;
use App\Models\Service\ServiceCategory;
use App\Models\Township;
use App\Models\Building;
use App\Models\Service\ServiceArea;
use Aws\Api\Service;
use Faker;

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
        $this->createHKCompanySubServiceCategory = $this->createHKCompanySubServiceCategory();
        $this->createSuccessMsg = trans('message.createSuccessMsg');
        $this->township = $this->createTownship();
        $this->buildingType = $this->createBuildingType();
        $this->updateSuccessMsg = trans('message.updateSuccessMsg');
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


    public function setFirebaseHttpFake()
    {
        Http::fake([
            // Stub a JSON response for Firebase FCM Service
            config('services.fcm.url') => Http::response([
                'multicast_id' => 6692833006585714998,
                'success' => 1,
                'failure' => 0,
                'canonical_ids' => 0,
                "results" => [
                    "message_id" => "0:1610080661795997%8f12a3548f12a354"
                ]
            ], 200, ['Headers'])
        ]);
    }

    public function createVendorGroup()
    {
        return VendorGroup::create([
        'name' => config('mock_data.vendorInfo.groupName')
        ]);
    }

    public function createVendorInformation($vendorGroupId)
    {
        return VendorInformation::create([
            'name' => config('mock_data.vendorInfo.name'),
            'vendor_group_id' => $vendorGroupId,
            'business_id' => config('mock_data.vendorInfo.businessId'),
            'business_logo' => config('mock_data.vendorInfo.businessLogo'),
            'license_photo' => config('mock_data.vendorInfo.licensePhoto'),
            'warranty' => '2',
            'email' => config('mock_data.vendorInfo.email'),
            'phone' => config('mock_data.vendorInfo.phone'),
            'address' => config('mock_data.vendorInfo.address'),
            'is_individual' => null,

        ]);
    }

    public function createUser($vendorInfoId)
    {
        return User::create([
                'vendor_id' => $vendorInfoId? $vendorInfoId : 0,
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
        'device_id' => config('mock_data.deviceId'),
        'device_token' => config('mock_data.deviceToken'),
        'device_os_type' => 'ios',
        'last_actived_at' => now(),
        ]);
    }

    public function createVendorAvailableService($vendorId, $serviceCategoryId)
    {
        return VendorAvaliableService::create([
            'vendor_id' => $vendorId,
            'service_category_id' => $serviceCategoryId,
        ]);
    }

    public function createHKCompanySubServiceCategory()
    {
        return SubServiceCategory::create([
            'name' => config('mock_data.hkCompanySubServiceType.name'),
            'service_category_id' => config('enums.serviceCategory.housekeeping'),
            'price_unit' => config('mock_data.hkCompanySubServiceType.priceUnit'),
        ]);
    }

    public function createHKCompanyServiceType($subServiceCategoryId)
    {
        return ServiceType::create([
            'service_category_id' => config('enums.serviceCategory.housekeeping'),
            'service_name' => "Hourly",
            'service_description' => "Hire a Heavy Worker to load or unload and setting up heavy items and other general labor tasks in your house, business, and organization.",
            'is_package' => 1,
            'image' => config('enums.serviceCategory.housekeeping'),
            'service_details_description' => "Hire a Heavy Worker to load or unload and setting up heavy items and other general labor tasks in your house, business, and organization.",
            'sub_service_category_id' => $subServiceCategoryId,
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
    
    public function createVoucher($orderId)
    {
        return VoucherMaster::create([
            'voucher_code'=> config('mock_data.voucherInfo.voucherCode'),
            'order_id'=> $orderId,
            'customer_id' => $this->createPersonalInfo->client_user_id,
            'vendor_id' =>$this->vendorInfo->id,
            'total_price'=> config('mock_data.voucherInfo.totalPrice'),
            'discount_percent' => config('mock_data.voucherInfo.discountPercent'),
            'discount_amount' => config('mock_data.voucherInfo.discountAmount'),
            'net_amount'=> config('mock_data.voucherInfo.netAmount'),
            'status' => config('mock_data.voucherInfo.activeStatus'),
            'date' => now(),
            'remark' => config('mock_data.remark'),
            'sign' =>null,
        ]);
    }
    public function createVoucherDetail($voucher)
    {
        VoucherDetail::insert(
            [
                [
                    'voucher_master_id'=> $voucher->id,
                    'service_type_id'=> config('mock_data.voucherInfo.serviceTypeIdOne'),
                    'price' =>  config('mock_data.voucherInfo.price'),
                    'qty' =>   config('mock_data.voucherInfo.qty'),
                    'discount_percent' =>  config('mock_data.voucherInfo.discountPercent'),
                    'discount_amount' => null,
                    'line_total'=>  config('mock_data.voucherInfo.lineTotal'),
                    'description' => null
                ],
                [
                    'voucher_master_id'=> $voucher->id,
                    'service_type_id'=> config('mock_data.voucherInfo.serviceTypeIdOne'),
                    'price' =>  config('mock_data.voucherInfo.price'),
                    'qty' =>   config('mock_data.voucherInfo.qty'),
                    'discount_percent' =>  null,
                    'discount_amount' => config('mock_data.voucherInfo.discountAmount'),
                    'line_total'=>  config('mock_data.voucherInfo.lineTotal'),
                    'description' => null
                ],
                [
                    'voucher_master_id'=> $voucher->id,
                    'service_type_id'=> null,
                    'price' =>  config('mock_data.voucherInfo.price'),
                    'qty' =>   config('mock_data.voucherInfo.qty'),
                    'discount_percent' =>  config('mock_data.voucherInfo.discountPercent'),
                    'discount_amount' => config('mock_data.voucherInfo.discountAmount'),
                    'line_total'=>  config('mock_data.voucherInfo.lineTotal'),
                    'description' => config('mock_data.voucherInfo.description'),
                ]
            ]
        );
    }

    public function createServiceCategory()
    {
        $datas = [
            [
                'name' => config('mock_data.airconServiceName')
            ],
            [
                'name' => config('mock_data.hkServiceName')
            ],
            [
                'name' => config('mock_data.foodServiceName')
            ],
            [
                'name' => config('mock_data.electricalServiceName')
            ]
        ];

        ServiceCategory::insert($datas);
    }

    public function createTownship()
    {
        $faker = new Faker\Generator();
        $faker->addProvider(new Faker\Provider\ne_NP\Address($faker));
        Township::insert(
            [
            [
                'township_name' => $faker->cityName,
                'zone_id' => config('zones.zoneSelections.1.id'),
            ],
            [
                'township_name' => $faker->cityName,
                'zone_id' => config('zones.zoneSelections.2.id'),
            ],
            [
                'township_name' => $faker->cityName,
                'zone_id' => config('zones.zoneSelections.3.id'),
            ],
            [
                'township_name' => $faker->cityName,
                'zone_id' => config('zones.zoneSelections.4.id'),
            ],
            [
                'township_name' => $faker->cityName,
                'zone_id' => config('zones.zoneSelections.5.id'),
            ],
            [
                'township_name' => $faker->cityName,
                'zone_id' => config('zones.zoneSelections.6.id'),
            ],
            [
                'township_name' => $faker->cityName,
                'zone_id' => config('zones.zoneSelections.7.id'),
            ],
            [
                'township_name' => $faker->cityName,
                'zone_id' => config('zones.zoneSelections.8.id'),
            ],
            [
                'township_name' => $faker->cityName,
                'zone_id' => config('zones.zoneSelections.9.id'),
            ],
            [
                'township_name' => $faker->cityName,
                'zone_id' => config('zones.zoneSelections.10.id'),
            ],
            [
                'township_name' => $faker->cityName,
                'zone_id' => config('zones.zoneSelections.11.id'),
            ],
            [
                'township_name' => config('mock_data.townshipName'),
                'zone_id' => config('zones.zoneSelections.12.id'),
            ],
            [
                'township_name' => $faker->cityName,
                'zone_id' => config('zones.zoneSelections.13.id'),
            ],
            [
                'township_name' => $faker->cityName,
                'zone_id' => config('zones.zoneSelections.14.id'),
            ],
            [
                'township_name' => config('zones.zoneSelections.15.name'),
                'zone_id' => config('zones.zoneSelections.15.id'),
            ]
            ]
        );
    }

    public function createServiceArea($serviceCategoryId)
    {
        return  ServiceArea::create([
            "service_category_id"=>$serviceCategoryId,
            "vendor_id"=>$this->vendorInfo->id,
            "zone_id"=>config('mock_data.zoneId'),
            "township_id"=>config('mock_data.townshipId')
        ]);
    }

    public function createBuildingType()
    {
        return  Building::create([
            "name" => config('mock_data.buildingTypeName')
        ]);
    }

    public function createElectricalServiceType($subServiceCategoryId)
    {
        return ServiceType::create([
            'service_category_id' => config('mock_data.electricalService'),
            'service_name' => config('mock_data.electricalServiceTypeName'),
            'sub_service_category_id' => $subServiceCategoryId,
            'item_type' => 2,
        ]);
    }

    public function createAircon($subServiceCategoryId)
    {
        return ServiceType::create([
            'service_category_id' => config('mock_data.ariconServiceId'),
            'service_name' => config('mock_data.airConserviceType'),
            'sub_service_category_id' => $subServiceCategoryId,
            'item_type' => 2,
        ]);
    }
}
