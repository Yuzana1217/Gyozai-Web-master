<?php

Route::namespace('API')
    ->group(function () {
    // 全般のルート
    Route::get('/bases/list', 'CommonController@getListBase');
    Route::get('/{base_number}/get_notification_count', 'CommonController@getNotificationCount');

    // 「製造」と「入庫」のルート
    Route::get('/{base_number}/orders/list', 'OrdersController@getList');
    Route::post('/{base_number}/orders/store', 'OrdersController@storeItem');

    // 「出荷」のルート
    Route::get('/{base_number}/deliveries/send/list', 'DeliveryController@getSendList');
    Route::post('/{base_number}/deliveries/send/store', 'DeliveryController@storeSendList');

    // 「入荷」のルート
    Route::get('/{base_number}/deliveries/receive/list', 'DeliveryController@getReceiveList');
    Route::post('/{base_number}/deliveries/receive/store', 'DeliveryController@storeReceiveList');

    // 「開封」のルート
    Route::get('/{base_number}/opens/list', 'OpenController@getOpenList');
    Route::post('/{base_number}/opens/store', 'OpenController@storeOpenList');

    // 「廃棄」のルート
    Route::get('/{base_number}/discards/list', 'DiscardController@getDiscardList');
    Route::post('/{base_number}/discards/store', 'DiscardController@storeDiscardList');

    // 「バット廃棄」のルート
    Route::get('/{base_number}/vat/discards/list', 'DiscardController@getVatDiscardList');
    Route::post('/{base_number}/vat/discards/store', 'DiscardController@storeVatDiscardList');
});
