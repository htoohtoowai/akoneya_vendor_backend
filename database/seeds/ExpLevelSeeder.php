<?php

use Illuminate\Database\Seeder;

class ExpLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('exp_levels')->insert([
            [
                'level_no' => 1,
                'from_exp_point' => 0,
                'to_exp_point' => 1000
            ],
            [
                'level_no' => 2,
                'from_exp_point' => 1001,
                'to_exp_point' => 2000
            ],
            [
                'level_no' => 3,
                'from_exp_point' => 2001,
                'to_exp_point' => 3000
            ],
            [
                'level_no' => 4,
                'from_exp_point' => 3001,
                'to_exp_point' => 4000
            ],
            [
                'level_no' => 5,
                'from_exp_point' =>4001,
                'to_exp_point' => 5000
            ],
            [
                'level_no' => 6,
                'from_exp_point' => 5001,
                'to_exp_point' => 6000
            ],
            [
                'level_no' => 7,
                'from_exp_point' => 6001,
                'to_exp_point' => 7000
            ],
            [
                'level_no' => 8,
                'from_exp_point' => 7001,
                'to_exp_point' => 8000
            ],
            [
                'level_no' => 9,
                'from_exp_point' => 8001,
                'to_exp_point' => 9000
            ],
            [
                'level_no' => 10,
                'from_exp_point' => 9001,
                'to_exp_point' => 10000
            ]
        ]);
    }
}
