<?php

use Illuminate\Database\Seeder;

class QuotationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // How many genres you need, defaulting to 10
        $count = (int)$this->command->ask('How many quotation do you need ?', 10);

        $this->command->info("Creating {$count} quotation .");

        // Create the Genre
        $genres = factory(App\Models\Quotation::class, $count)->create();

        $this->command->info('quotation created!');
    }
}
