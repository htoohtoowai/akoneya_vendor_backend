<?php

use Illuminate\Database\Seeder;

class ElectricalServiceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('service_types')->insert([
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 6,
                'service_name' => 'Light bulb',
                'mm_service_name' => 'မီးလုံး/မီးချောင်း'
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 6,
                'service_name' => 'Plug (normal)',
                'mm_service_name' => 'မီးပလပ်(သာမန်)'
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 6,
                'service_name' => 'Plug (Aircon / washing machine / Stove / Refrigerator)',
                'mm_service_name' => 'မီးပလပ်(Aircon/washing machine/မီးဖို/Refrigerator)'
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 6,
                'service_name' => 'Light switch',
                'mm_service_name' => 'မီးခလုပ်'
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 6,
                'service_name' => 'Sub meter',
                'mm_service_name' => null
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 6,
                'service_name' => 'Breaker',
                'mm_service_name' => null
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 7,
                'service_name' => 'Light bulb',
                'mm_service_name' => 'မီးလုံး/မီးချောင်း'
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 7,
                'service_name' => 'Plug (normal)',
                'mm_service_name' => 'မီးပလပ်(သာမန်)'
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 7,
                'service_name' => 'Plug (Aircon / washing machine / Stove / Refrigerator)',
                'mm_service_name' => 'မီးပလပ်(Aircon/washing machine/မီးဖို/Refrigerator)'
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 7,
                'service_name' => 'Light switch',
                'mm_service_name' => 'မီးခလုပ်'
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 7,
                'service_name' => 'Sub meter',
                'mm_service_name' => null
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 7,
                'service_name' => 'Breaker',
                'mm_service_name' => null
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 7,
                'service_name' => 'Shock',
                'mm_service_name' => 'ရှော့ဖြစ်ခြင်း'
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 8,
                'service_name' => 'Light bulb',
                'mm_service_name' => 'မီးလုံး/မီးချောင်း'
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 8,
                'service_name' => 'Plug (normal)',
                'mm_service_name' => 'မီးပလပ်(သာမန်)'
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 8,
                'service_name' => 'Plug (Aircon / washing machine / Stove / Refrigerator)',
                'mm_service_name' => 'မီးပလပ်(Aircon/washing machine/မီးဖို/Refrigerator)'
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 8,
                'service_name' => 'Light switch',
                'mm_service_name' => 'မီးခလုပ်'
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 8,
                'service_name' => 'Sub meter',
                'mm_service_name' => null
            ],
            [
                'service_category_id' => 4,
                'sub_service_category_id'=> 8,
                'service_name' => 'Breaker',
                'mm_service_name' => null
            ],
        ]);

    }
}
