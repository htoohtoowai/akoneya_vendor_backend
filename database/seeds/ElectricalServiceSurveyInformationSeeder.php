<?php

use Illuminate\Database\Seeder;

class ElectricalServiceSurveyInformationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // How many genres you need, defaulting to 10
        $count = (int)$this->command->ask('How many electric service survey information do you need ?', 10);

        $this->command->info("Creating {$count} electric service  survey information .");

        // Create the Genre
        $genres = factory(App\Models\ElectricalService\ElectricalServiceSurveyInformation::class, $count)->create();

        $this->command->info('electric service  survey information created!');
    }
}
