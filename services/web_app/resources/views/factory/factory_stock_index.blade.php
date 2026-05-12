@extends('shared.layout')

@section('title')

    {{ __('factory.screen.index.page_title') }}

@endsection

@section('style')

    <link rel="stylesheet" href="{{ asset('assets/styles/datepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/styles/factory_stock.css') }}">

@endsection

@section('content')

    <div class="main-content">
        <div class="sc--content sc--factory sc--factory--index position-relative">
            <div class="factory-sticky-header">
                <div class="row mb-4">
                    <div class="col-auto">
                        <h3 class="sc--title">
                            {{ __('factory.screen.index.screen_title') }}
                        </h3>
                    </div>
                </div>
                <form action="{{ route('factory.order.store') }}" method="post" class="factory-order-form">
                    @csrf
                    <div class="row align-items-center mb-3">
                        <div class="col-2">
                            <select name="base_number" class="js--select-factory-list"
                                    onchange="getFactoryItemList(this.value);">
                                @foreach($factoryList as $factory)
                                    <option value="{{ $factory->base_number }}">{{ $factory->base_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-2">
                            <label for="lot_number">
                                {{ __('factory.screen.index.order_form.lot_number') }}
                            </label>
                        </div>
                        <div class="col-2">
                            <label for="package_number">
                                {{ __('factory.screen.index.order_form.package_number') }}
                            </label>
                        </div>
                        <div class="col-2">
                            <label for="ordered_at">
                                {{ __('factory.screen.index.order_form.order_at') }}
                            </label>
                        </div>
                        <div class="col-2"></div>
                        <div class="col-2 text-right">
                            <a class="factory-history-link" href="{{ route('factory.histories.stock') }}">
                                {{ __('factory.screen.index.order_form.factory_history') }}
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-2">
                            <select name="item_number" class="js--select-item-list"
                                    onchange="var factoryNumber = $('.js--select-factory-list').val();
                                    validateCreateOrder();
                                    getFactoryOrderList(factoryNumber, this.value);
                                    getFactoryStockedList(factoryNumber, this.value);
                                    getCurrentStockedCount(factoryNumber, this.value);
                                    getSafetyStockCount(factoryNumber, this.value);">
                            </select>
                        </div>
                        <div class="col-2">
                            <input id="lot_number" onkeyup="validateCreateOrder();" value="0"
                                   onchange="validateCreateOrder();" type="number"
                                   name="lot_number" min="0" class="form-control">
                        </div>
                        <div class="col-2">
                            <input id="package_number" onkeyup="validateCreateOrder();" value="0"
                                   onchange="validateCreateOrder();" type="number"
                                   name="package_number" min="0" class="form-control">
                        </div>
                        <div class="col-2">
                            <input id="ordered_at" onchange="validateCreateOrder();"
                                   type="text" name="ordered_at" class="form-control" autocomplete="off">
                        </div>
                        <div class="col-2">
                            <button type="button" class="form-submit-button in-active js--show-confirm-modal-button"
                                    disabled="disabled" onclick="showCreateConfirmModal()">
                                {{ __('factory.screen.index.order_form.submit') }}
                            </button>
                        </div>
                    </div>

                    <div class="modal fade gz--confirm-modal" id="createOrderConfirmModal"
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
                                        </span>{!! __('factory.screen.index.confirm_create_modal.confirm_text') !!}
                                    </h3>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="gz--modal-cancel mr-5" data-dismiss="modal">
                                        {{ __('factory.screen.index.confirm_create_modal.cancel_button') }}
                                    </button>
                                    <button type="button" class="gz--modal-submit" onclick="submitFactoryOrder()">
                                        {{ __('factory.screen.index.confirm_create_modal.confirm_button') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="factory-content">
                <div class="page-section mb-5">
                    <div class="mb-4">
                        <h3 class="section-title mb-0 d-inline-block">
                            {{ __('factory.screen.index.order_list.section_title') }}
                        </h3>
                        <a class="simulation__link d-inline-block float-right" href="{{ route('factory.screen.simulation') }}">
                            {{ __('factory.screen.index.order_list.simulation_link') }}
                        </a>
                    </div>
                    <table class="table factory-order-table" id="table__factory_order_list">
                        <thead>
                            <tr>
                                <th>{{ __('factory.screen.index.order_list.item_number') }}</th>
                                <th>{{ __('factory.screen.index.order_list.item_name') }}</th>
                                <th>{{ __('factory.screen.index.order_list.order_quantity') }}</th>
                                <th>{{ __('factory.screen.index.order_list.ordered_at') }}</th>
                                <th>{{ __('factory.screen.index.order_list.read_at') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="js--factory-order-list">
                        </tbody>
                    </table>
                </div>

                <div class="page-section mb-5">
                    <h3 class="section-title mb-4">
                        {{ __('factory.screen.index.stock_list.section_title') }}
                    </h3>
                    <table class="table factory-stock-table" id="table__factory_stock_list">
                        <thead>
                            <tr>
                                <th>{{ __('factory.screen.index.stock_list.item_number') }}</th>
                                <th>{{ __('factory.screen.index.stock_list.item_name') }}</th>
                                <th>{{ __('factory.screen.index.stock_list.lot_number') }}</th>
                                <th>{{ __('factory.screen.index.stock_list.current_count') }}</th>
                                <th>{{ __('factory.screen.index.stock_list.expired_at') }}</th>
                                <th>{{ __('factory.screen.index.stock_list.ordered_at') }}</th>
                                <th>{{ __('factory.screen.index.stock_list.sent_count') }}</th>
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

    <div class="modal fade gz--confirm-modal" id="cancelOrderConfirmModal"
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
                        {{ __('factory.screen.index.confirm_cancel_modal.confirm_text') }}
                    </h3>
                </div>
                <div class="modal-footer">
                    <button type="button" class="gz--modal-cancel mr-5"
                            data-dismiss="modal">
                        {{ __('factory.screen.index.confirm_cancel_modal.cancel_button') }}
                    </button>
                    <input type="hidden" name="production_order_number" value="">
                    <button type="button" class="gz--modal-submit cancel__button" onclick="submitCancelFactoryOrder()">
                        {{ __('factory.screen.index.confirm_cancel_modal.confirm_button') }}
                    </button>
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
        var factoryOrderTable = $('#table__factory_order_list').DataTable({
            'paging': false,
            'info': false,
            'searching': false,
            'columnDefs': [
                {
                    'targets': [0, 1, 5],
                    'orderable': false
                }
            ],
            'language': {
                'emptyTable': '{{ __('factory.message.index.order_list.no_data') }}'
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
                'emptyTable': '{{ __('factory.message.index.stock_list.no_data') }}'
            }
        });

        $( document ).ready(function() {
            validateCreateOrder();
            getFactoryItemList($('.js--select-factory-list').val());
            var orderedAtInput = $('#ordered_at');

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

                getFactoryOrderList(factoryNumber, itemNumber);
                getFactoryStockedList(factoryNumber, itemNumber);
                getCurrentStockedCount(factoryNumber, itemNumber);
                getSafetyStockCount(factoryNumber, itemNumber);
            }).fail(function() {
                console.log('工場の商品一覧を取得することができません。');
            });

            validateCreateOrder();
        }

        function showCreateConfirmModal() {
            var baseNumberInput = $('select[name="base_number"] option:selected');
            var itemNumberInput = $('select[name="item_number"] option:selected');
            var lotNumberInput = $('input[name="lot_number"]');
            var packageNumberInput = $('input[name="package_number"]');
            var orderedAtInput = $('input[name="ordered_at"]');

            var orderAt = new Date(orderedAtInput.val());

            var confirmText = baseNumberInput.text() + 'で'
                + itemNumberInput.text() + 'を'
                + lotNumberInput.val() + 'ロット'
                + packageNumberInput.val() + '袋 <br />'
                + (orderAt.getMonth() + 1) + '月'
                + orderAt.getDate() + '日';

            $('#createOrderConfirmModal .js--confirm-modal-dynamic-content').html(confirmText);
            $('#createOrderConfirmModal').modal('show');
        }

        function validateCreateOrder() {
            var validatedValue = (function () {
                var lotNumberInput = $('input[name="lot_number"]');
                var packageNumberInput =  $('input[name="package_number"]');

                lotNumberInput.val(convertToIntegerValue(lotNumberInput.val()));
                packageNumberInput.val(convertToIntegerValue(packageNumberInput.val()));

                var baseNumber = $('select[name="base_number"]').val();
                var itemNumber = $('select[name="item_number"]').val();
                var lotNumber = parseInt(lotNumberInput.val(), 10);
                var packageNumber = parseInt(packageNumberInput.val(), 10);
                var orderedAt = $('input[name="ordered_at"]').val();

                return (baseNumber !== null)
                    && (itemNumber !== null)
                    && !isNaN(lotNumber)
                    && !isNaN(packageNumber)
                    && !(lotNumber === 0 && packageNumber === 0)
                    && orderedAt !== '';
            })();

            if(validatedValue) {
                $('.js--show-confirm-modal-button').removeClass('in-active').prop('disabled', false)
            } else {
                $('.js--show-confirm-modal-button').addClass('in-active').prop('disabled', true)
            }
        }

        function submitFactoryOrder() {
            var token = $('input[name="_token"]').val();
            var baseNumber = $('select[name="base_number"]').val();
            var itemNumber = $('select[name="item_number"]').val();
            var lotNumber = $('input[name="lot_number"]').val();
            var packageNumber = $('input[name="package_number"]').val();
            var orderedAt = $('input[name="ordered_at"]').val();

            $.ajax({
                method: 'POST',
                url: '/factory/orders',
                dataType: 'json',
                data: {
                    '_token' : token,
                    'base_number' : baseNumber,
                    'item_number' : itemNumber,
                    'lot_number' : lotNumber,
                    'package_number' : packageNumber,
                    'ordered_at' : orderedAt
                }
            }).done(function (ajaxReturnData) {
                getFactoryOrderList(baseNumber, itemNumber);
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
                $('#createOrderConfirmModal').modal('hide');
            });
        }

        function getFactoryOrderList(factoryNumber, itemNumber) {
            var orderListTable = $('.js--factory-order-list');
            orderListTable.LoadingOverlay('show');

            $.ajax({
                method: 'GET',
                url: '/factory/get_factory_order_list',
                dataType: 'json',
                data: {
                    'factory_number' : factoryNumber,
                    'item_number' : itemNumber
                }
            }).done(function (ajaxReturnData) {
                factoryOrderTable.clear().draw();
                ajaxReturnData.orderList.forEach(function(order){
                    var packagePerLot = parseInt(order.package_per_lot, 10);
                    var orderQuantity = parseInt(order.order_quantity, 10);
                    var lotNumber = Math.floor(orderQuantity/packagePerLot);
                    var packageNumber = orderQuantity%packagePerLot;
                    var orderQuantityString = lotNumber + 'ロット' + packageNumber + '袋';

                    factoryOrderTable.row.add([
                        order.item_number,
                        order.item_name,
                        orderQuantityString,
                        order.ordered_at,
                        order.read_at,
                        '<button type="button" class="cancel-order-button" onclick="cancelFactoryOrder('
                        + order.production_order_number
                        + ')">{{ __('factory.screen.index.order_list.cancel_button') }}</button>'
                    ]).column( '3' ).order( 'asc' ).draw();
                });
                orderListTable.LoadingOverlay('hide');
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

        function convertToIntegerValue(value) {
            if(value === ''){
                return 0
            }

            return parseInt(value, 10);
        }

        function cancelFactoryOrder(orderId) {
            $('#cancelOrderConfirmModal input[name="production_order_number"]').val(orderId);
            $('#cancelOrderConfirmModal').modal('show');
        }

        function submitCancelFactoryOrder() {
            var token = $('input[name="_token"]').val();
            var baseNumber = $('select[name="base_number"]').val();
            var itemNumber = $('select[name="item_number"]').val();
            var productionOrderNumber = $('input[name="production_order_number"]').val();

            $.ajax({
                method: 'POST',
                url: '/factory/orders/cancel',
                dataType: 'json',
                data: {
                    '_token' : token,
                    'production_order_number' : productionOrderNumber
                }
            }).done(function (ajaxReturnData) {
                getFactoryOrderList(baseNumber, itemNumber);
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
                $('#cancelOrderConfirmModal').modal('hide');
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
