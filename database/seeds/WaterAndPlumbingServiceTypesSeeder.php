<?php

use Illuminate\Database\Seeder;

class WaterAndPlumbingServiceTypesSeeder extends Seeder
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
                'service_category_id' => 5,
                'sub_service_category_id'=> 16,
                'service_name' => '',
                'mm_service_name' => 'ရေပိုက်အသစ်တပ်ဆင်ခြင်း'
            ],
            [
                'service_category_id' => 5,
                'sub_service_category_id'=> 16,
                'service_name' => '',
                'mm_service_name' => 'ရေပိုက်ပိတ်ခြင်း'
            ],
            [
                'service_category_id' => 5,
                'sub_service_category_id'=> 16,
                'service_name' => '',
                'mm_service_name' => 'ရေချိုးခန်း/ဘေစင်ရေမဆင်းခြင်း'
            ],
            [
                'service_category_id' => 5,
                'sub_service_category_id'=> 16,
                'service_name' => '',
                'mm_service_name' => 'ရေပိုက်ခေါင်း/ရေပန်းလဲလှယ်ခြင်း'
            ],
            [
                'service_category_id' => 5,
                'sub_service_category_id'=> 18,
                'service_name' => '',
                'mm_service_name' => 'မော်တာအသစ်တပ်ဆင်ခြင်း'
            ],
            [
                'service_category_id' => 5,
                'sub_service_category_id'=> 18,
                'service_name' => '',
                'mm_service_name' => 'မော်တာပြုပြင်ခြင်း/စစ်ဆေးခြင်း'
            ],
            [
                'service_category_id' => 5,
                'sub_service_category_id'=> 18,
                'service_name' => '',
                'mm_service_name' => 'ရေချုခြင်း (လေခိုခြင်း/ဂျီးပိတ်ခြင်း)'
            ],

            
            [
                'service_category_id' => 5,
                'sub_service_category_id'=> 17,
                'service_name' => '',
                'mm_service_name' => 'စက်အသစ်တပ်ဆင်ခြင်း'
            ],
            [
                'service_category_id' => 5,
                'sub_service_category_id'=> 17,
                'service_name' => '',
                'mm_service_name' => 'ပြုပြင်/စစ်ဆေးခြင်း'
            ],

            [
                'service_category_id' => 5,
                'sub_service_category_id'=> 19,
                'service_name' => '',
                'mm_service_name' => 'စက်အသစ်တပ်ဆင်ခြင်း'
            ],
            [
                'service_category_id' => 5,
                'sub_service_category_id'=> 19,
                'service_name' => '',
                'mm_service_name' => 'ပြုပြင်/စစ်ဆေးခြင်း'
            ],

            [
                'service_category_id' => 5,
                'sub_service_category_id'=> 20,
                'service_name' => '',
                'mm_service_name' => 'စက်အသစ်တပ်ဆင်ခြင်း'
            ],
            [
                'service_category_id' => 5,
                'sub_service_category_id'=> 20,
                'service_name' => '',
                'mm_service_name' => 'ပြုပြင်/စစ်ဆေးခြင်း'
            ],

        ]);

    }
}
