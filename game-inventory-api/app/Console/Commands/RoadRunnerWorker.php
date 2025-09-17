<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RoadRunnerWorker extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:road-runner-worker';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Start RoadRunner gRPC worker';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $server = new Server();
        $server->registerService(new InventoryService());
        $server->serve("pipes");
        return self::SUCCESS;
    }
}
