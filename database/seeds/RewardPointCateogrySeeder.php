<?php

use Illuminate\Database\Seeder;

class RewardPointCateogrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('reward_point_categories')->insert([
            [
                'name' => "Success order",
                'target_point' => 100,
            ],
            [
                'name' => "Daily Login",
                'target_point' => 200,
            ],
            [
                'name' => "First time Facebook Share",
                'target_point' => 100,
            ],
            [
                'name' => "Member Level Upgrade",
                'target_point' => 1000,
            ],
            [
                'name' => "Refer friend",
                'target_point' => 500,
            ],
            [
                'name' => "First Register with phone number",
                'target_point' => 500,
            ],
            [
                'name' => "Complete Profile",
                'target_point' => 100,
            ],
        ]);
    }
}
