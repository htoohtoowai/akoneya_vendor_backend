<?php

use Illuminate\Database\Seeder;

class WaterAndPlumbingSubServiceCategorySeeder extends Seeder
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
                'service_category_id' => 5,
                'name' => 'ရေသန့်စက် Service',
                'mm_name' => 'ရေသန့်စက် Service',
                'is_individual' => null,
                'price_unit' => 'hr',
                'code' => 1,
            ],
            [
                'service_category_id' => 5,
                'name' => 'ရေပိုက်လိုင်း Service',
                'mm_name' => 'ရေပိုက်လိုင်း Service',
                'is_individual' => null,
                'price_unit' => 'hr',
                'code' => null,
            ],
            [
                'service_category_id' => 5,
                'name' => 'ရေမော်တာ Service',
                'mm_name' => 'ရေမော်တာ Service',
                'is_individual' => 1,
                'price_unit' => 'hr',
                'code' => 1,
            ],
            [
                'service_category_id' => 5,
                'name' => 'ရေပူ/ရေအေး Service',
                'mm_name' => 'ရေပူ/ရေအေး Service',
                'is_individual' => 1,
                'price_unit' => 'hr',
                'code' => null,
            ],
            [
                'service_category_id' => 5,
                'name' => 'အဝတ်လျှော်စက်ပိုက်လိုင်း',
                'mm_name' => 'အဝတ်လျှော်စက်ပိုက်လိုင်း',
                'is_individual' => null,
                'price_unit' => 'hr',
                'code' => null,
            ],
        ]);
    }
}
