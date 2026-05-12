@extends('shared.layout')

@section('title')

    {{ __('factory.screen.history.send.page_title') }}

@endsection

@section('style')

    <link rel="stylesheet" href="{{ asset('assets/styles/factory_history.css') }}">

@endsection

@section('content')

    <div class="main-header sticky-header">
        <div class="row">
            <div class="col-auto">
                <h3 class="sc--title">
                    {{ __('factory.screen.history.send.screen_title') }}
                </h3>
            </div>
        </div>

        <div class="discard__filter">
            <div class="d-flex">
                <div class="js__date_show show__current__date" data-date="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
                    {{ \Carbon\Carbon::now()->format('Y年 n月 d日') }}
                </div>
                <div class="btn__select__date mr-2">
                    <button type="button" class="js__button_yesterday btn__date" onclick="changeDate(-1)">
                        {{ __('factory.screen.history.stock.yesterday') }}
                    </button>
                </div>
                <div class="btn__select__date mr-2">
                    <button type="button" class="js__button_today btn__date" onclick="changeDate(0)">
                        {{ __('factory.screen.history.stock.today') }}
                    </button>
                </div>
                <div class="btn__select__date">
                    <button type="button" class="js__button_tomorrow btn__date" onclick="changeDate(1)">
                        {{ __('factory.screen.history.stock.tomorrow') }}
                    </button>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-2 filter_control_action">
                <div class="mb-3">
                    <select class="js__history_type select__box" onchange="window.location.pathname = this.value">
                        <option value="/factory/histories/stock">
                            {{ __('factory.screen.history.stock.type_list.stock') }}
                        </option>
                        <option value="/factory/histories/send" selected>
                            {{ __('factory.screen.history.stock.type_list.send') }}
                        </option>
                        <option value="/factory/histories/discard">
                            {{ __('factory.screen.history.stock.type_list.discard') }}
                        </option>
                    </select>
                </div>
                <div class="mb-3">
                    <select class="js__base_number select__box" onchange="getItemList(this.value);">
                        @foreach($baseList as $base)
                            <option value="{{ $base->base_number }}">{{ $base->base_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select class="js__item_number select__box" onchange="getSendList(
                        $('.js__base_number').val(),
                        this.value,
                        $('.js__date_show').attr('data-date'));">
                    </select>
                </div>
            </div>
        </div>

    </div>
    <div class="main-content">
        <div class="sc--content sc--factory sc--factory--history position-relative">
            <table class="table" id="table__factory_send_list">
                <thead>
                    <tr>
                        <th>{{ __('factory.screen.history.send.list.item_number') }}</th>
                        <th>{{ __('factory.screen.history.send.list.item_name') }}</th>
                        <th>{{ __('factory.screen.history.send.list.lot_number') }}</th>
                        <th>{{ __('factory.screen.history.send.list.send_quantity') }}</th>
                        <th>{{ __('factory.screen.history.send.list.send_to') }}</th>
                        <th>{{ __('factory.screen.history.send.list.send_at') }}</th>
                    </tr>
                </thead>
                <tbody class="js__factory_history_append_list">
                </tbody>
            </table>
            <a href="{{ route('factory.stock.list') }}" class="back__button mt-5">
                {{ __('factory.screen.history.send.back_button') }}
            </a>
        </div>
    </div>

@endsection

@section('javascript')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-loading-overlay/2.1.6/loadingoverlay.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

    <script type="text/javascript">
        var factorySendTable = $('#table__factory_send_list').DataTable({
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
                'emptyTable': '{{ __('factory.message.history.send.list.no_data') }}'
            }
        });

        $( document ).ready(function() {
            getItemList($('.js__base_number').val());
        });

        function getItemList(factoryNumber) {
            var itemList = $('.js__item_number');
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
                getSendList(
                    $('.js__base_number').val(),
                    $('.js__item_number').val(),
                    $('.js__date_show').attr('data-date')
                );
            });
        }

        function changeDate(value) {
            var dateShowElement = $('.js__date_show');
            if(moment().format('YYYY-MM-DD') !== dateShowElement.attr('data-date') || value !== 0) {
                var currentDate = value === 0 ? moment() : moment(dateShowElement.attr('data-date'));
                var showDate = currentDate.add(value, 'days');
                dateShowElement.text(showDate.format('YYYY年 M月 D日'));
                dateShowElement.attr('data-date', showDate.format('YYYY-MM-DD'));
                getSendList(
                    $('.js__base_number').val(),
                    $('.js__item_number').val(),
                    dateShowElement.attr('data-date')
                );
            }
        }

        function getSendList(baseNumber, itemNumber, date) {
            $('#table__factory_send_list').LoadingOverlay('show');
            $.ajax({
                method: 'GET',
                url: '/factory/histories/get_send_list',
                dataType: 'json',
                data: {
                    'base_number' : baseNumber,
                    'item_number' : itemNumber,
                    'date' : date
                }
            }).done(function (ajaxReturnData) {
                factorySendTable.clear().draw();
                ajaxReturnData.historyList.forEach(function(history){
                    factorySendTable.row.add([
                        history.item_number,
                        history.item_name,
                        history.lot_number,
                        history.sent_count,
                        history.sent_to,
                        history.sent_time
                    ]).column( '5' ).order( 'asc' ).draw();
                });
                $('#table__factory_send_list').LoadingOverlay('hide');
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
