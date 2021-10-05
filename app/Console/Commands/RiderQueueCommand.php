<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class RiderQueueCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'search:rider';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Search Rider';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $request = Request::create('api/search-rider', 'GET');
        $response = app()->handle($request);
        $responseBody = json_decode($response->getContent(), true);
        Log::channel('search')->info('SEARCH-RIDER',$responseBody);
    }
}
