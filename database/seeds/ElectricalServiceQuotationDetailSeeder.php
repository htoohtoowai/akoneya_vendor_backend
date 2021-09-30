<?php

use Illuminate\Database\Seeder;

class ElectricalServiceQuotationDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // How many genres you need, defaulting to 10
        $count = (int)$this->command->ask('How many electric service quotation detail do you need ?', 10);

        $this->command->info("Creating {$count} electric service quotation detail.");

        // Create the Genre
        $genres = factory(App\Models\ElectricalService\ElectricalServiceQuotationDetail::class, $count)->create();

        $this->command->info('electric service quotation detail created!');
    }
}
