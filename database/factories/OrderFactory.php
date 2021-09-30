<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Order;
use Faker\Generator as Faker;

$factory->define(Order::class, function (Faker $faker) {
    return [
        'order_code'=>$faker->uuid(),
        'customer_id'=>function () {
            return App\User::inRandomOrder()->first()->id;
        },
        'desire_date' =>$faker->dateTime()->format('Y-m-d'),
        'desire_time' => $faker->dateTime()->format('H:i:s'),
        'zone_id' => $faker->numberBetween(1, 14),
        'township_id' => function () {
            return App\Models\Township::inRandomOrder()->first()->id;
        },
        'phone' => $faker->e164PhoneNumber,
        'address' => $faker->address,
        'address_latitude' => $faker->latitude($min = 10, $max = 30) ,
        'address_longitude' =>  $faker->longitude($min = 90, $max = 100),
        'point' =>$faker->numberBetween(100, 10000),
        'survey_status'=>1,
    ];
});
