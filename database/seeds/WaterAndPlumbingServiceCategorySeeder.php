<?php

use Illuminate\Database\Seeder;

class WaterAndPlumbingServiceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('service_categories')->insert([
            "id" => 5,
            "name" => "Water & Plumbing Service"
        ]);
    }
}
