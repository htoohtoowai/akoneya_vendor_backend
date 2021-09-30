<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\ElectricalService\ElectricalServiceVoucherDetail;
use Faker\Generator as Faker;

$factory->define(ElectricalServiceVoucherDetail::class, function (Faker $faker) {
    return [
        'voucher_master_id' => function () {
            return App\Models\Vouchers\VoucherMaster::inRandomOrder()->first()->id;
        },
        'service_type_id'=> function () {
            return App\Models\Service\ServiceType::inRandomOrder()->first()->id;
        },
        'sub_service_category_id'=> function () {
            return App\Models\Service\SubServiceCategory::inRandomOrder()->first()->id;
        },
        'building_type_id'=> function () {
            return App\Models\Building::inRandomOrder()->first()->id;
        },
        'electrical_service_category_id'=> function () {
            return App\Models\ElectricalService\ElectricalServiceCategory::inRandomOrder()->first()->id;
        },
        'price' => $faker->numberBetween(1000, 100000),
        'quantity' => $faker->numberBetween(1, 10),
        'total_price' => $faker->numberBetween(1000, 100000),
    ];
});
