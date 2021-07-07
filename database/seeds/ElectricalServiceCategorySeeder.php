<?php

use Illuminate\Database\Seeder;

class ElectricalServiceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('electrical_service_categories')->insert([
            [
                'name' => 'Installation of new power lines',
                'name_mm' => 'မီးလိုင်းအသစ် စ/ဆုံး တပ်ဆင်ခြင်း'
            ],
            [
                'name' => 'Reinstalling power lines',
                'name_mm' => 'မီးလိုင်းထပ်မံတပ်ဆင်ခြင်း'
            ],
            [
                'name' => 'Power line splitting',
                'name_mm' => 'မီးလိုင်းခွဲခြင်း'

            ],
            [
                'name' => 'Installation of main brakes',
                'name_mm' => 'မိန်းဘရေကာတပ်ဆင်ခြင်း'          
            ],
            [
                'name' => 'Earth',
                'name_mm' => 'Earth ချခြင်း'            
            ]
            
        ]);
    }
}
