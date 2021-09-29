<?php

use Illuminate\Database\Seeder;

class ElectricalServiceOrderDetailsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // How many genres you need, defaulting to 10
        $count = (int)$this->command->ask('How many electric service order detail do you need ?', 10);

        $this->command->info("Creating {$count} electric service order detail.");

        // Create the Genre
        $genres = factory(App\Models\ElectricalService\ElectricalServiceOrderDetails::class, $count)->create();

        $this->command->info('electric service order detail created!');
    }
}
