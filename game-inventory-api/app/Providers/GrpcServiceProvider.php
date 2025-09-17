<?php

namespace App\Providers;

use App\Grpc\InventoryService as InventoryGrpc;
use Illuminate\Support\ServiceProvider;
use Spiral\RoadRunner\GRPC\Server as GrpcServer;

class GrpcServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Bound in rr worker command.
    }
}
