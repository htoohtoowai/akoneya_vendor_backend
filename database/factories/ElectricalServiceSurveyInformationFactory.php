<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\ElectricalService\ElectricalServiceSurveyInformation;
use Faker\Generator as Faker;

$factory->define(ElectricalServiceSurveyInformation::class, function (Faker $faker) {
    return [
        'order_id' =>function () {
            return App\Models\Order::inRandomOrder()->first()->id;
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
        'quantity' => $faker->numberBetween(1, 10),
        'price' => $faker->numberBetween(1000, 100000),
    ];
});
