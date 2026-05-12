<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Services\API\CommonServiceInterface;
use App\Services\API\CommonService;
use App\Services\API\DiscardServiceInterface;
use App\Services\API\DiscardService;
use App\Services\API\OrdersServiceInterface;
use App\Services\API\OrdersService;
use App\Services\API\DeliveryServiceInterface;
use App\Services\API\DeliveryService;
use App\Services\API\OpenServiceInterface;
use App\Services\API\OpenService;

class APIServiceProvider extends ServiceProvider
{

    public function register()
    {
        $this->app->bind(CommonServiceInterface::class, CommonService::class);
        $this->app->bind(DiscardServiceInterface::class, DiscardService::class);
        $this->app->bind(OrdersServiceInterface::class, OrdersService::class);
        $this->app->bind(DeliveryServiceInterface::class, DeliveryService::class);
        $this->app->bind(OpenServiceInterface::class, OpenService::class);
    }

    public function boot()
    {
        //
    }

}
