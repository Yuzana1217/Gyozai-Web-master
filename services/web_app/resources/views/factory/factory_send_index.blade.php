@extends('shared.layout')

@section('title')

    {{ __('factory.screen.send.page_title') }}

@endsection

@section('style')

    <link rel="stylesheet" href="{{ asset('assets/styles/datepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/styles/factory_send.css') }}">

@endsection

@section('content')

    <div class="main-content">
        <div class="sc--content sc--factory sc--factory--send position-relative">
            <div class="factory-sticky-header">
                <div class="row mb-4">
                    <div class="col-auto">
                        <h3 class="sc--title">
                            {{ __('factory.screen.send.screen_title') }}
                        </h3>
                    </div>
                </div>
                <form action="{{ route('factory.send.store') }}" method="post" class="factory-send-form">
                    @csrf
                    <div class="row align-items-start">
                        <div class="col-2">
                            <select name="base_number" class="js--select-factory-list mb-3 form-element"
                                    onchange="getFactoryItemList(this.value); changeSubmitButtonStatus()">
                                @foreach($factoryList as $factory)
                                    <option value="{{ $factory->base_number }}">{{ $factory->base_name }}</option>
                                @endforeach
                            </select>
                            <select name="item_number" class="js--select-item-list mb-3 form-element"
                                    onchange="var factoryNumber = $('.js--select-factory-list').val();
                                    getLotNumberList(factoryNumber, this.value);
                                    getSendAvailableShopList(this.value);
                                    getFactorySendList(factoryNumber, this.value);
                                    getFactoryStockedList(factoryNumber, this.value);
                                    getCurrentStockedCount(factoryNumber, this.value);
                                    getSafetyStockCount(factoryNumber, this.value);
                                    changeSubmitButtonStatus(); ">
                            </select>
                            <select name="lot_number"
                                    class="js--select-lot-list form-element"
                                    onchange="setMaxCount();
                                    changeSubmitButtonStatus();">
                            </select>
                        </div>
                        <div class="col-2 js--form-send-to-col">
                            <label class="mb-3 form-element">
                                {{ __('factory.screen.send.send_form.send_to') }}
                            </label>
                            @foreach(range(0, 4) as $index)
                                <select data-shop-index="{{ $index }}"
                                        class="mb-3 form-element js__base_number_select"
                                        name="shops[{{ $index }}][receive_base_number]">
                                </select>
                            @endforeach
                        </div>
                        <div class="col-2 js--form-package-number-col">
                            <label class="mb-3 form-element">
                                {{ __('factory.screen.send.send_form.package_number') }}
                            </label>
                            @foreach(range(0, 4) as $index)
                                <input type="number" data-shop-index="{{ $index }}"
                                       name="shops[{{ $index }}][order_quantity]" value="0"
                                       class="mb-3 form-element js__shop_order_number" min="0"
                                       onchange="changeSubmitButtonStatus()"
                                       onkeyup="changeSubmitButtonStatus()">
                            @endforeach
                        </div>
                        <div class="col-2 js--form-send-at-col">
                            <label class="mb-3 form-element">
                                {{ __('factory.screen.send.send_form.send_at') }}
                            </label>
                            @foreach(range(0, 4) as $index)
                                <input type="text"
                                       data-shop-index="{{ $index }}"
                                       name="shops[{{ $index }}][ordered_at]"
                                       class="mb-3 form-element js__init_datepicker"
                                       onchange="changeSubmitButtonStatus()">
                            @endforeach
                        </div>
                        <div class="col-2 js--form-send-all-col">
                            <label class="mb-3 form-element"> </label>
                            @foreach(range(0, 4) as $index)
                                <label class="mb-3 form-element checkbox--send-all"
                                       data-shop-index="{{ $index }}">
                                    <input type="checkbox" name="shops[{{ $index }}][send_all]"
                                           onchange="handlingCheckboxAll(this)"
                                           data-shop-index="{{ $index }}">全て出荷
                                </label>
                            @endforeach
                        </div>
                        <div class="col-2">
                            <a class="mb-3 form-element factory-history-link text-right"
                               href="{{ route('factory.histories.stock') }}">
                                {{ __('factory.screen.send.send_form.factory_history') }}
                            </a>
                            <button type="button" class="form-element form-submit-button js--show-confirm-modal-button"
                                    onclick="showSendConfirmModal()">
                                {{ __('factory.screen.send.send_form.submit') }}
                            </button>
                        </div>
                    </div>

                    <div class="modal fade gz--confirm-modal" id="createSendOrderConfirmModal"
                         tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="gz--modal-close" data-dismiss="modal">
                                        <img src="{{ asset('/assets/images/close.svg') }}" alt="modal close icon">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <h3 class="gz--modal-message">
                                        <span class="js--confirm-modal-dynamic-content">
                                        </span>{!! __('factory.screen.send.confirm_send_modal.confirm_text') !!}
                                    </h3>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="gz--modal-cancel mr-5" data-dismiss="modal">
                                        {{ __('factory.screen.send.confirm_send_modal.cancel_button') }}
                                    </button>
                                    <button type="button" class="gz--modal-submit" onclick="submitFactorySend()">
                                        {{ __('factory.screen.send.confirm_send_modal.confirm_button') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="factory-content">
                <div class="page-section mb-5">
                    <h3 class="section-title mb-4">
                        {{ __('factory.screen.send.send_list.section_title') }}
                    </h3>
                    <table class="table factory-send-table" id="table__factory_send_list">
                        <thead>
                            <tr>
                                <th>{{ __('factory.screen.send.send_list.item_number') }}</th>
                                <th>{{ __('factory.screen.send.send_list.item_name') }}</th>
                                <th>{{ __('factory.screen.send.send_list.lot_number') }}</th>
                                <th>{{ __('factory.screen.send.send_list.order_quantity') }}</th>
                                <th>{{ __('factory.screen.send.send_list.receive_base_name') }}</th>
                                <th>{{ __('factory.screen.send.send_list.ordered_at') }}</th>
                                <th>{{ __('factory.screen.send.send_list.read_at') }}</th>
                                <th style="width: 75px;"> </th>
                            </tr>
                        </thead>
                        <tbody class="js--factory-send-list">
                        </tbody>
                    </table>
                </div>

                <div class="page-section mb-5">
                    <h3 class="section-title mb-4">
                        {{ __('factory.screen.send.stock_list.section_title') }}
                    </h3>
                    <table class="table factory-stock-table" id="table__factory_stock_list">
                        <thead>
                            <tr>
                                <th>{{ __('factory.screen.send.stock_list.item_number') }}</th>
                                <th>{{ __('factory.screen.send.stock_list.item_name') }}</th>
                                <th>{{ __('factory.screen.send.stock_list.lot_number') }}</th>
                                <th>{{ __('factory.screen.send.stock_list.current_count') }}</th>
                                <th>{{ __('factory.screen.send.stock_list.expired_at') }}</th>
                                <th>{{ __('factory.screen.send.stock_list.ordered_at') }}</th>
                                <th>{{ __('factory.screen.send.stock_list.sent_count') }}</th>
                            </tr>
                        </thead>
                        <tbody class="js--factory-stock-list">
                        </tbody>
                    </table>
                </div>

                <div class="page-section">
                    <div class="gz-widget widget-safety-stock mr-5">
                        {{ __('factory.screen.index.widget.safety_stock') }}
                        <span class="js--safety-stock-count">0</span>
                        {{ __('factory.screen.index.widget.package') }}
                    </div>
                    <div class="gz-widget widget-total-stock">
                        {{ __('factory.screen.index.widget.current_stock') }}
                        <span class="js--total-stock-count">0</span>
                        {{ __('factory.screen.index.widget.package') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade gz--confirm-modal" id="cancelSendConfirmModal"
         tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="gz--modal-close" data-dismiss="modal">
                        <img src="{{ asset('/assets/images/close.svg') }}" alt="modal close icon">
                    </button>
                </div>
                <div class="modal-body">
                    <h3 class="gz--modal-message">
                        {{ __('factory.screen.send.confirm_cancel_modal.confirm_text') }}
                    </h3>
                </div>
                <div class="modal-footer">
                    <button type="button" class="gz--modal-cancel mr-5"
                            data-dismiss="modal">
                        {{ __('factory.screen.send.confirm_cancel_modal.cancel_button') }}
                    </button>
                    <form action="{{ route('factory.send.cancel') }}" method="post">
                        @csrf
                        <input type="hidden" name="delivery_order_number" value="">
                        <button type="button" class="gz--modal-submit cancel__button" onclick="submitCancelFactorySend()">
                            {{ __('factory.screen.send.confirm_cancel_modal.confirm_button') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('javascript')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-loading-overlay/2.1.6/loadingoverlay.min.js"></script>
    <script src="{{ asset('assets/javascript/datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/javascript/datepicker.ja-JP.js') }}"></script>

    <script type="text/javascript">
        var factorySendTable = $('#table__factory_send_list').DataTable({
            'paging': false,
            'info': false,
            'searching': false,
            'columnDefs': [
                {
                    'targets': [0, 1, 7],
                    'orderable': false
                }
            ],
            'language': {
                'emptyTable': '{{ __('factory.message.send.send_list.no_data') }}'
            }
        });

        var factoryStockTable = $('#table__factory_stock_list').DataTable({
            'paging': false,
            'info': false,
            'searching': false,
            'columnDefs': [
                {
                    'targets': [0, 1],
                    'orderable': false
                }
            ],
            'language': {
                'emptyTable': '{{ __('factory.message.send.stock_list.no_data') }}'
            }
        });

        $( document ).ready(function() {
            var orderedAtInput = $('.js__init_datepicker');

            orderedAtInput.datepicker({
                language: 'ja-JP',
                startDate: new Date(),
                autoPick: true,
                autoHide: true,
                weekStart: 0,
                format: 'yyyy.mm.dd'
            });

            orderedAtInput.on('hide.datepicker', function (element) {
                var orderAtValue = Date.parse(element.currentTarget.value);
                if (isNaN(orderAtValue)) {
                    orderedAtInput.datepicker('setDate', new Date());
                }
            });

            getFactoryItemList($('.js--select-factory-list').val());
        });

        function getFactoryItemList(factoryNumber) {
            var itemList = $('.js--select-item-list');
            itemList.LoadingOverlay('show');
            itemList.html('');

            $.ajax({
                method: 'GET',
                url: '/factory/get_factory_items',
                dataType: 'json',
                data: {
                    'factory_number' : factoryNumber
                }
            }).done(function (ajaxReturnData) {
                ajaxReturnData.itemList.forEach(function(item){
                    itemList.append('<option value="' + item.item_number + '">' + item.item_name + '</option>')
                });
                itemList.LoadingOverlay('hide');

                var factoryNumber = $('.js--select-factory-list').val();
                var itemNumber = $('.js--select-item-list').val();

                getLotNumberList(factoryNumber, itemNumber);
                getSendAvailableShopList(itemNumber);

                getFactorySendList(factoryNumber, itemNumber);
                getFactoryStockedList(factoryNumber, itemNumber);
                getCurrentStockedCount(factoryNumber, itemNumber);
                getSafetyStockCount(factoryNumber, itemNumber);
            });
        }

        function getFactoryStockedList(factoryNumber, itemNumber) {
            var stockedListTable = $('.js--factory-stock-list');
            stockedListTable.LoadingOverlay('show');

            $.ajax({
                method: 'GET',
                url: '/factory/get_factory_stocked_list',
                dataType: 'json',
                data: {
                    'factory_number' : factoryNumber,
                    'item_number' : itemNumber
                }
            }).done(function (ajaxReturnData) {
                factoryStockTable.clear().draw();

                ajaxReturnData.stockedList.forEach(function(stocked){
                    var expiredTime = stocked.is_expired
                        ? '<span style="color: #ff0000">' + stocked.expired_at + '</span>'
                        : '<span>' + stocked.expired_at + '</span>';
                    var lotNumber = stocked.is_discard
                        ? '<span style="color: #ff0000">' + stocked.lot_number + '</span>'
                        : '<span>' + stocked.lot_number + '</span>';

                    factoryStockTable.row.add([
                        stocked.item_number,
                        stocked.item_name,
                        lotNumber,
                        stocked.current_count,
                        expiredTime,
                        stocked.stocked_time,
                        stocked.sent_count
                    ]).column( '4' ).order( 'asc' ).draw();
                });
                stockedListTable.LoadingOverlay('hide');
            });
        }

        function getCurrentStockedCount(factoryNumber, itemNumber) {
            $.ajax({
                method: 'GET',
                url: '/factory/get_current_stocked_count',
                dataType: 'json',
                data: {
                    'factory_number' : factoryNumber,
                    'item_number' : itemNumber
                }
            }).done(function (ajaxReturnData) {
                $('.js--total-stock-count').text(ajaxReturnData.stockedCount);
            }).fail(function() {
                $('.js--total-stock-count').text(0);
            });
        }

        function getSafetyStockCount(factoryNumber, itemNumber) {
            $.ajax({
                method: 'GET',
                url: '/factory/get_safety_stock_count',
                dataType: 'json',
                data: {
                    'factory_number' : factoryNumber,
                    'item_number' : itemNumber
                }
            }).done(function (ajaxReturnData) {
                $('.js--safety-stock-count').text(ajaxReturnData.safetyStockCount);
            }).fail(function() {
                $('.js--safety-stock-count').text(0);
            });
        }

        function getLotNumberList(factoryNumber, itemNumber) {
            var lotList = $('.js--select-lot-list');
            lotList.LoadingOverlay('show');
            lotList.html('');

            $.ajax({
                method: 'GET',
                url: '/factory/get_factory_stocked_list',
                dataType: 'json',
                data: {
                    'factory_number' : factoryNumber,
                    'item_number' : itemNumber
                }
            }).done(function (ajaxReturnData) {
                ajaxReturnData.stockedList.forEach(function(lot){
                    if(!lot.is_discard){
                        lotList.append('<option value="' + lot.lot_number + '" data-max="'
                            + lot.current_count + '">' + lot.lot_number + '</option>')
                    }
                });
                setMaxCount();
                lotList.LoadingOverlay('hide');
            });
        }

        function setMaxCount() {
            var maxValue =  $('.js--select-lot-list option:selected').attr('data-max');
            $('.js__shop_order_number').attr('max', typeof(maxValue) === 'undefined' ? 0 : maxValue);
        }

        function getSendAvailableShopList(itemNumber) {
            $.ajax({
                method: 'GET',
                url: '/factory_send/get_send_available_shop_list',
                dataType: 'json',
                data: {
                    'item_number' : itemNumber
                }
            }).done(function (ajaxReturnData) {
                $('.js__base_number_select').html('');
                ajaxReturnData.shopList.forEach(function(element) {
                    $('.js__base_number_select').append('<option value="'
                        + element.base_number + '">' + element.base_name + '</option>');
                });
            });
        }

        function validateFormElement() {
            if($('.js--select-factory-list').val() === null) { return false; }
            if($('.js--select-item-list').val() === null) { return false; }
            if($('.js--select-lot-list').val() === null) { return false; }
            var correctCount = $('.checkbox--send-all input:checked').length;
            $('.js--form-package-number-col input[type="number"]').each(function() {
                $( this ).val(convertToIntegerValue($( this ).val()));
                if($( this ).val() > 0) { correctCount ++; }
            });
            return correctCount > 0;
        }

        function changeSubmitButtonStatus() {
            if(validateFormElement()) {
                $('.js--show-confirm-modal-button').removeClass('in-active').prop('disabled', false)
            } else {
                $('.js--show-confirm-modal-button').addClass('in-active').prop('disabled', true)
            }
        }

        function handlingCheckboxAll(element) {
            $('.checkbox--send-all input:checkbox(:checked)').not(element).prop('checked', false);
            $('.js__shop_order_number').val(0);
            var shopIndex = $(element).attr('data-shop-index');
            var orderQuantityElement = $('input[name="shops[' + shopIndex + '][order_quantity]"]');
            orderQuantityElement.val(orderQuantityElement.attr('max'));

            changeSubmitButtonStatus();
        }

        function convertToIntegerValue(value) {
            if(value === ''){
                return 0
            }

            return parseInt(value, 10);
        }

        function getFactorySendList(baseNumber, itemNumber) {
            var sendListTable = $('.js--factory-send-list');
            sendListTable.LoadingOverlay('show');

            $.ajax({
                method: 'GET',
                url: '/factory_send/get_send_list',
                dataType: 'json',
                data: {
                    'base_number' : baseNumber,
                    'item_number' : itemNumber,
                }
            }).done(function (ajaxReturnData) {
                factorySendTable.clear().draw();

                ajaxReturnData.sendList.forEach(function(send){
                    factorySendTable.row.add([
                        send.item_number,
                        send.item_name,
                        send.lot_number,
                        send.send_quantity,
                        send.receive_base_name,
                        send.ordered_at,
                        send.is_read,
                        '<button type="button" class="cancel-order-button" onclick="cancelFactorySend('
                        + send.delivery_order_number
                        + ')">' + '{{ __('factory.screen.send.send_list.cancel_button') }}'
                    ]).column( '5' ).order( 'asc' ).draw();
                });

                sendListTable.LoadingOverlay('hide');
            });
        }

        function cancelFactorySend($factorySendId) {
            $('#cancelSendConfirmModal input[name="delivery_order_number"]').val($factorySendId);
            $('#cancelSendConfirmModal').modal('show');
        }

        function showSendConfirmModal() {
            $('#createSendOrderConfirmModal .js--confirm-modal-dynamic-content').html(dynamicContentGenerate());
            $('#createSendOrderConfirmModal').modal('show');
        }

        function dynamicContentGenerate() {
            var baseName = $('select[name="base_number"] option:selected').text();
            var itemName = $('select[name="item_number"] option:selected').text();
            var lotNumber = $('select[name="lot_number"] option:selected').text();
            var indexCount = $('.js--form-send-to-col select').length;

            for (var i = 0; i < indexCount; i++) {
                if($('input[name="shops[' + i + '][send_all]"]').is(':checked')) {
                    var receiveBaseName = $('select[name="shops[' + i + '][receive_base_number]"] option:selected').text();
                    var orderAt = new Date($('input[name="shops[' + i + '][ordered_at]"]').val());

                    return 'ロット番号' + lotNumber
                        + 'の' + itemName + 'を' + baseName + 'から <br />' + receiveBaseName
                        + 'に全て' + (orderAt.getMonth() + 1) + '月' + orderAt.getDate() + '日に出荷します<br />';
                }
            }

            var confirmText = 'ロット番号' + lotNumber
                + 'の' + itemName + 'を' + baseName + 'から <br />';

            for (var j = 0; j < indexCount; j++) {
                var subOrderQuantity = $('input[name="shops[' + j + '][order_quantity]"]').val();

                if(subOrderQuantity != 0)
                {
                    var subReceiveBaseName = $('select[name="shops[' + j + '][receive_base_number]"] option:selected').text();
                    var subOrderAt = new Date($('input[name="shops[' + j + '][ordered_at]"]').val());

                    confirmText += subReceiveBaseName + 'に' + subOrderQuantity + '袋'
                        + (subOrderAt.getMonth() + 1) + '月' + subOrderAt.getDate() + '日に出荷します<br />';
                }
            }

            return confirmText;
        }

        function submitFactorySend() {
            var baseNumber = $('select[name="base_number"]').val();
            var itemNumber = $('select[name="item_number"]').val();

            $.ajax({
                method: 'POST',
                url: '{{ route('factory.send.store') }}',
                dataType: 'json',
                data: {
                    '_token' : $('input[name="_token"]').val(),
                    'base_number' : baseNumber,
                    'item_number' : itemNumber,
                    'lot_number' : $('select[name="lot_number"]').val(),
                    'shops[0][receive_base_number]' : $('select[name="shops[0][receive_base_number]"]').val(),
                    'shops[1][receive_base_number]' : $('select[name="shops[1][receive_base_number]"]').val(),
                    'shops[2][receive_base_number]' : $('select[name="shops[2][receive_base_number]"]').val(),
                    'shops[3][receive_base_number]' : $('select[name="shops[3][receive_base_number]"]').val(),
                    'shops[4][receive_base_number]' : $('select[name="shops[4][receive_base_number]"]').val(),
                    'shops[0][order_quantity]' : $('input[name="shops[0][order_quantity]"]').val(),
                    'shops[1][order_quantity]' : $('input[name="shops[1][order_quantity]"]').val(),
                    'shops[2][order_quantity]' : $('input[name="shops[2][order_quantity]"]').val(),
                    'shops[3][order_quantity]' : $('input[name="shops[3][order_quantity]"]').val(),
                    'shops[4][order_quantity]' : $('input[name="shops[4][order_quantity]"]').val(),
                    'shops[0][ordered_at]' : $('input[name="shops[0][ordered_at]"]').val(),
                    'shops[1][ordered_at]' : $('input[name="shops[1][ordered_at]"]').val(),
                    'shops[2][ordered_at]' : $('input[name="shops[2][ordered_at]"]').val(),
                    'shops[3][ordered_at]' : $('input[name="shops[3][ordered_at]"]').val(),
                    'shops[4][ordered_at]' : $('input[name="shops[4][ordered_at]"]').val()
                }
            }).done(function (ajaxReturnData) {
                getFactorySendList(baseNumber, itemNumber);
                new Noty({
                    text: ajaxReturnData.success,
                    type: 'success',
                    theme: 'metroui',
                    layout: 'topRight',
                    timeout: 5000,
                    progressBar: true,
                    animation   : {
                        open : 'animated bounceInRight',
                        close: 'animated bounceOutRight'
                    }
                }).show();
            }).fail(function (ajaxReturnData) {
                if(typeof(ajaxReturnData.responseJSON.error) === 'string') {
                    new Noty({
                        text: ajaxReturnData.responseJSON.error,
                        type: 'error',
                        theme: 'metroui',
                        layout: 'topRight',
                        timeout: 5000,
                        progressBar: true,
                        animation   : {
                            open : 'animated bounceInRight',
                            close: 'animated bounceOutRight'
                        }
                    }).show();
                }

                if(typeof(ajaxReturnData.responseJSON.errors) === 'object') {
                    Object.entries(ajaxReturnData.responseJSON.errors).forEach(([key, value]) => {
                        new Noty({
                            text: value,
                            type: 'error',
                            theme: 'metroui',
                            layout: 'topRight',
                            timeout: 5000,
                            progressBar: true,
                            animation   : {
                                open : 'animated bounceInRight',
                                close: 'animated bounceOutRight'
                            }
                        }).show();
                    });
                }
            }).always(function () {
                $('#createSendOrderConfirmModal').modal('hide');
            });
        }

        function submitCancelFactorySend() {
            var token = $('input[name="_token"]').val();
            var baseNumber = $('select[name="base_number"]').val();
            var itemNumber = $('select[name="item_number"]').val();
            var deliveryOrderNumber = $('input[name="delivery_order_number"]').val();

            $.ajax({
                method: 'POST',
                url: '{{ route('factory.send.cancel') }}',
                dataType: 'json',
                data: {
                    '_token' : token,
                    'delivery_order_number' : deliveryOrderNumber
                }
            }).done(function (ajaxReturnData) {
                getFactorySendList(baseNumber, itemNumber);
                new Noty({
                    text: ajaxReturnData.success,
                    type: 'success',
                    theme: 'metroui',
                    layout: 'topRight',
                    timeout: 5000,
                    progressBar: true,
                    animation   : {
                        open : 'animated bounceInRight',
                        close: 'animated bounceOutRight'
                    }
                }).show();
            }).fail(function (ajaxReturnData) {
                new Noty({
                    text: ajaxReturnData.responseJSON.error,
                    type: 'error',
                    theme: 'metroui',
                    layout: 'topRight',
                    timeout: 5000,
                    progressBar: true,
                    animation   : {
                        open : 'animated bounceInRight',
                        close: 'animated bounceOutRight'
                    }
                }).show();
            }).always(function () {
                $('#cancelSendConfirmModal').modal('hide');
            });
        }

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                new Noty({
                    text: '{{ $error }}',
                    type: 'error',
                    theme: 'metroui',
                    layout: 'topRight',
                    timeout: 5000,
                    progressBar: true,
                    animation   : {
                        open : 'animated bounceInRight',
                        close: 'animated bounceOutRight'
                    }
                }).show();
            @endforeach
        @endif

    </script>

@endsection
