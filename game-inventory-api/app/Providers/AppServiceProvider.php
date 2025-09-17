<?php

namespace App\Providers;

use App\Services\Inventory\ItemService;
use App\Services\Messaging\RabbitPublisher;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(RabbitPublisher::class, function ($app) {
            return new RabbitPublisher(config('rabbitmq'));
        });

        $this->app->singleton(ItemService::class, function ($app) {
            return new ItemService(
                $app->make(RabbitPublisher::class)
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
