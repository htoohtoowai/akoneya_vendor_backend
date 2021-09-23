<?php

use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // How many genres you need, defaulting to 10
        $count = (int)$this->command->ask('How many order do you need ?', 10);

        $this->command->info("Creating {$count} order .");

        // Create the Genre
        $genres = factory(App\Models\Order::class, $count)->create();

        $this->command->info('order created!');
    }
}
