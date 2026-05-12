<?php

Route::get('/', function () { return redirect()->route('login'); });

// ユーザー認証のルート
Route::namespace('Auth')->group(function () {
    Route::get('/login', 'SessionController@create')->name('login');
    Route::post('/login', 'SessionController@store');
    Route::delete('/logout', 'SessionController@destroy')->name('logout');
    Route::post('/send_password', 'ForgotPasswordController@sendMail')->name('send_password');
});

Route::middleware(['auth'])->group(function () {
    // 工場在庫のルート
    Route::get('/factory/stock', 'FactoryStockController@index')->name('factory.stock.list');
    Route::get('/factory/get_factory_items', 'FactoryStockController@getFactoryItemList');
    Route::get('/factory/get_factory_order_list', 'FactoryStockController@getFactoryOrderList');
    Route::get('/factory/get_factory_stocked_list', 'FactoryStockController@getFactoryStockedList');
    Route::get('/factory/get_current_stocked_count', 'FactoryStockController@getCurrentStockedCount');
    Route::get('/factory/get_safety_stock_count', 'FactoryStockController@getSafetyStockCount');
    Route::get('/factory/simulation', 'FactoryScreenController@simulation')->name('factory.screen.simulation');
    Route::get('/factory/get_simulation_list', 'FactoryScreenController@getSimulationList');
    Route::get('/factory/extend', 'FactoryScreenController@extend')->name('factory.screen.extend');

    // 工場履歴のルート
    Route::get('/factory/histories/stock', 'FactoryHistoryController@showStock')->name('factory.histories.stock');
    Route::get('/factory/histories/get_stock_list', 'FactoryHistoryController@getStockList');
    Route::get('/factory/histories/send', 'FactoryHistoryController@showSend')->name('factory.histories.send');
    Route::get('/factory/histories/get_send_list', 'FactoryHistoryController@getSendList');
    Route::get('/factory/histories/discard', 'FactoryHistoryController@showDiscard')->name('factory.histories.discard');
    Route::get('/factory/histories/get_discard_list', 'FactoryHistoryController@getDiscardList');

    // 工場の製造指示のルート
    Route::post('/factory/orders', 'FactoryOrderController@store')->name('factory.order.store');
    Route::post('/factory/orders/cancel', 'FactoryOrderController@cancel')->name('factory.order.cancel');

    // 出荷指示のルート
    Route::get('/factory_send', 'FactorySendController@index')->name('factory.send.list');
    Route::post('/factory_send', 'FactorySendController@store')->name('factory.send.store');
    Route::get('/factory_send/get_send_available_shop_list', 'FactorySendController@getSendAvailableShopList');
    Route::get('/factory_send/get_send_list', 'FactorySendController@getSendList');
    Route::post('/factory_send/cancel', 'FactorySendController@cancel')->name('factory.send.cancel');

    // 拠点管理のルート
    Route::prefix('bases')->group(function () {
        Route::get('/', 'BaseController@index')->name('base.list');
        Route::get('/create', 'BaseController@create')->name('base.create');
        Route::post('/', 'BaseController@store')->name('base.store');
        Route::get('/{id}/edit', 'BaseController@edit')->name('base.edit');
        Route::post('/{id}', 'BaseController@update')->name('base.update');
        Route::delete('/{id}', 'BaseController@destroy')->name('base.delete');
    });

    // 商品管理のルート
    Route::prefix('items')->group(function () {
        Route::get('/', 'ItemController@index')->name('items.list');
        Route::get('/list_data', 'ItemController@dataItems');
        Route::get('/create', 'ItemController@create')->name('items.create');
        Route::post('/store', 'ItemController@store')->name('items.store');
        Route::get('/detail', 'ItemController@detail')->name('items.detail');
        Route::get('/edit', 'ItemController@edit')->name('items.edit');
        Route::post('/update', 'ItemController@update')->name('items.update');
        Route::get('/delete', 'ItemController@delete')->name('items.delete');
    });

    Route::prefix('shop_stocks')->group(function () {
        Route::get('/', 'ShopStockController@index')->name('shop_stocks.list');
        Route::get('/list_data', 'ShopStockController@listDataShopStocks');
        Route::get('/info_stocks', 'ShopStockController@infoShopStocks');
        Route::post('/update/vat_discard', 'ShopStockController@updateVatDiscard');

        Route::prefix('histories')->group(function () {
            Route::get('/', 'ShopStockController@shopStocksHistory')->name('shop_stocks.history');
            Route::get('/receive', 'ShopStockController@listReceiveHistories');
            Route::get('/open', 'ShopStockController@listOpenHistories');
            Route::get('/discard', 'ShopStockController@listDiscardHistories');
            Route::get('/vat_discard', 'ShopStockController@listVatDiscardHistories');
            Route::get('/move', 'ShopStockController@listMoveHistories');
        });

        Route::get('/move', 'ShopStockController@moveAchievements')->name('shop_stocks.move');
        Route::post('/move', 'ShopStockController@createMoveAchievements')->name('shop_stocks.move_update');
    });

    Route::prefix('discard')->group(function () {
        Route::get('/', 'DiscardController@listShopStocks')->name('discard.list');
        Route::get('/list_data', 'DiscardController@listDataShopStocks');
        Route::get('/histories', 'DiscardController@discardHistories')->name('discard.history');
        Route::get('/list_histories', 'DiscardController@listDiscardHistories');
        Route::get('/shop_stock', 'DiscardController@discard')->name('discard.shop_stock');
        Route::get('/list_shop_stocks', 'DiscardController@getShopStocksByLotNumber');
        Route::post('/shop_stocks', 'DiscardController@discardShopStocks')->name('discard.shop_stocks');
    });

    Route::prefix('deliveries')->group(function () {
        Route::get('/', 'DeliveryController@index')->name('deliveries.list');
        Route::get('/list_data_deliveries', 'DeliveryController@getDeliveries');
        Route::get('/list_data_send', 'DeliveryController@getSendAchievements');
        Route::get('/list_data_sent', 'DeliveryController@getSentAchievements');
        Route::post('/delete', 'DeliveryController@delete')->name('deliveries.delete');
    });
});
