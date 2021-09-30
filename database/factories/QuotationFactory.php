<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Quotation;
use Faker\Generator as Faker;

$factory->define(Quotation::class, function (Faker $faker) {
    return [
        'order_id' =>function () {
            return App\Models\Order::inRandomOrder()->first()->id;
        },
        'quotation_code'=>$faker->uuid(),
        'vendor_id'=>function () {
            return App\Models\Vendors\VendorInformation::inRandomOrder()->first()->id;
        },
        'total' => $faker->numberBetween(1000, 100000),
        'net_amount' => $faker->numberBetween(1000, 100000),
        'cover_letter' => $faker->text
    ];
});
