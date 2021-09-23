<?php

use Illuminate\Database\Seeder;

class VoucherMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // How many genres you need, defaulting to 10
        $count = (int)$this->command->ask('How many voucher do you need ?', 10);

        $this->command->info("Creating {$count} voucher .");

        // Create the Genre
        $genres = factory(App\Models\Vouchers\VoucherMaster::class, $count)->create();

        $this->command->info('voucher created!');
    }
}
