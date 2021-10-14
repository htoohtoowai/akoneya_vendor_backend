<?php

use Illuminate\Database\Seeder;

class RewardExpCateogrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('reward_exp_categories')->insert([
            [
                'name' => "First try to enter each feature",
                'target_exp_point' => 500,
            ],
            [
                'name' => "First success order in each feature",
                'target_exp_point' => 1000,
            ],
            [
                'name' => "New success order",
                'target_exp_point' => 500,
            ],
            [
                'name' => "Daily Login",
                'target_exp_point' => 200,
            ],
            [
                'name' => "Facebook Share",
                'target_exp_point' => 100,
            ],
            [
                'name' => "Refer friend",
                'target_exp_point' => 500,
            ],
            [
                'name' => "Rating, Review",
                'target_exp_point' => 100,
            ],
        ]);
    }
}
