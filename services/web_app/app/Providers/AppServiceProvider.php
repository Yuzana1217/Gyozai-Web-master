<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Services\AuthServiceInterface;
use App\Services\AuthService;
use App\Services\BaseService;
use App\Services\BaseServiceInterface;
use App\Services\CommonService;
use App\Services\CommonServiceInterface;
use App\Services\EncryptServiceInterface;
use App\Services\EncryptService;
use App\Services\FactoryServiceInterface;
use App\Services\FactoryScreenService;
use App\Services\FactoryScreenServiceInterface;
use App\Services\FactoryHistoryService;
use App\Services\FactoryHistoryServiceInterface;
use App\Services\FactoryService;
use App\Services\MailService;
use App\Services\MailServiceInterface;
use App\Services\ItemService;
use App\Services\ItemServiceInterface;
use App\Services\ShopStockService;
use App\Services\ShopStockServiceInterface;

class AppServiceProvider extends ServiceProvider
{

    public function register()
    {
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(BaseServiceInterface::class, BaseService::class);
        $this->app->bind(CommonServiceInterface::class, CommonService::class);
        $this->app->bind(EncryptServiceInterface::class, EncryptService::class);
        $this->app->bind(FactoryServiceInterface::class, FactoryService::class);
        $this->app->bind(FactoryScreenServiceInterface::class, FactoryScreenService::class);
        $this->app->bind(FactoryHistoryServiceInterface::class, FactoryHistoryService::class);
        $this->app->bind(MailServiceInterface::class, MailService::class);
        $this->app->bind(ItemServiceInterface::class, ItemService::class);
        $this->app->bind(ShopStockServiceInterface::class, ShopStockService::class);
    }

    public function boot()
    {
        //
    }

}
