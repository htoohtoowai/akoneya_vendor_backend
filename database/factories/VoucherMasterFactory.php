<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Vouchers\VoucherMaster;
use Faker\Generator as Faker;

$factory->define(VoucherMaster::class, function (Faker $faker) {
    return [
        'order_id' =>function () {
            return App\Models\Order::inRandomOrder()->first()->id;
        },
        'voucher_code'=>$faker->uuid(),
        'customer_id'=>function () {
            return App\PersonalInformation::inRandomOrder()->first()->id;
        },
        'vendor_id'=>function () {
            return App\Models\Vendors\VendorInformation::inRandomOrder()->first()->id;
        },
        'total_price'=> $faker->numberBetween(1000, 100000),
        'net_amount'=> $faker->numberBetween(1000, 100000),
        'status'=>$faker->randomElement([0,1,2]),
        'date'=> $faker->dateTime(),
    ];
});
