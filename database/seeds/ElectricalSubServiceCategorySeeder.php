<?php

use Illuminate\Database\Seeder;

class ElectricalSubServiceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('sub_service_categories')->insert([
            [
                'service_category_id' => 4,
                'name' => 'Domestic Installation Service',
                'mm_name' => 'အိမ်တွင်းမီးလိုင်းအသစ်ဆွဲခြင်း',
                'is_individual' => null,
                'price_unit' => 'hr',
                'code' => 1
            ],
            [
                'service_category_id' => 4,
                'name' => 'Maintenance and repair',
                'mm_name' => 'မီးလုံး/ချောင်း၊ပုလပ်၊မီးဖိုချောင်',
                'is_individual' => null,
                'price_unit' =>'hr',
                'code' => null
            ],
            [
                'service_category_id' => 4,
                'name' => 'Domestic Installation Service',
                'mm_name' => 'အိမ်တွင်းမီးလိုင်းအသစ်ဆွဲခြင်း',
                'is_individual' => 1,
                'price_unit' => 'hr',
                'code' => 1
            ],
            [
                'service_category_id' => 4,
                'name' => 'Maintenance and repair',
                'mm_name' => 'မီးလုံး/ချောင်း၊ပုလပ်၊မီးဖိုချောင်',
                'is_individual' => 1,
                'price_unit' =>'hr',
                'code' => null
            ],
            [
                'service_category_id' => 4,
                'name' => 'M&E Service',
                'mm_name' => null,
                'is_individual' => null,
                'price_unit' => 'hr',
                'code' => null
            ]
        ]);

    }
}
