<?php

use Illuminate\Database\Seeder;
use App\ClientNotificationCategory;

class ClientNotificationCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('client_notification_categories')->insert([
            [
                'name' => 'Social Media',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '101',
                'service_icon' => null
            ],
            [
                'name' => 'Shopping',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '102',
                'service_icon' => null
            ],
            [
                'name' => 'Aircon Service',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '103',
                'service_icon' => null
            ],
            [
                'name' => 'House Keeping',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '104',
                'service_icon' => null
            ],
            [
                'name' => 'Food',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '105',
                'service_icon' => null
            ],
            [
                'name' => 'Lottery',
                'name_mm' => 'ထီ',
                'name_zh' => null,
                'module_code' => '106',
                'service_icon' => 'uaa/profile/lotteryLogo.png'
            ],
            [
                'name' => 'Electrical Service',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '107',
                'service_icon' => null
            ],
            [
                'name' => 'Water & plumbing Service',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '108',
                'service_icon' => null
            ],
            [
                'name' => 'Job',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '109',
                'service_icon' => null
            ],
            [
                'name' => 'Real Estate',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '110',
                'service_icon' => null
            ],
            [
                'name' => 'Blog',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '111',
                'service_icon' => null
            ],
            [
                'name' => 'Broadband',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '112',
                'service_icon' => null
            ],
            [
                'name' => 'Calendar',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '113',
                'service_icon' => null
            ],
            [
                'name' => 'Directory',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '114',
                'service_icon' => null
            ],
            [
                'name' => 'Education',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '115',
                'service_icon' => null
            ],
            [
                'name' => 'Entertainment',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '116',
                'service_icon' => null
            ],
            [
                'name' => 'Exchange',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '117',
                'service_icon' => null
            ],
            [
                'name' => 'Expenses',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '118',
                'service_icon' => null
            ],
            [
                'name' => 'Fuel Rate',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '119',
                'service_icon' => null
            ],
            [
                'name' => 'Gold Price',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '120',
                'service_icon' => null
            ],
            [
                'name' => 'News',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '121',
                'service_icon' => null
            ],
            [
                'name' => 'Postal Code',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '122',
                'service_icon' => null
            ],
            [
                'name' => 'Bus Line',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '123',
                'service_icon' => null
            ],
            [
                'name' => 'Coupon',
                'name_mm' => null,
                'name_zh' => null,
                'module_code' => '124',
                'service_icon' => null
            ],
        ]);
    }
}
