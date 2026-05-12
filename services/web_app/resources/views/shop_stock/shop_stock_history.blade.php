@extends('shared.layout')

@section('title')
    {{__('shop_stock.screen.history.page_title')}}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/styles/shop_stock.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/styles/shop_stock_history.css') }}">
@endsection

@section('content')

    <div class="main-header sticky-header">
        <div class="row">
            <div class="col-auto">
                <h3 class="sc--title">
                    {{__('shop_stock.screen.history.screen_title')}}
                </h3>
            </div>
        </div>
        <div class="discard__filter">
            <div class="d-flex">
                <div class="show__current__date">
                    <span>{{$now->year}}</span>{{__('shop_stock.screen.history.filter.year')}}
                    <span>{{$now->month > 9 ? $now->month : '0' . $now->month}}</span>{{__('shop_stock.screen.history.filter.month')}}
                    <span>{{$now->day > 9 ? $now->day : '0' . $now->day}}</span>{{__('shop_stock.screen.history.filter.day')}}
                </div>
                <input class="show__current__date_input" value="{{$now->format('Y-m-d')}}" name="start_date" hidden>
                <div class="btn__select__date mr-2">
                    <button class="btn__date btn_previous_day">
                        {{__('shop_stock.screen.history.filter.previous_day')}}
                    </button>
                </div>
                <div class="btn__select__date mr-2">
                    <button class="btn__date btn_current_day">
                        {{__('shop_stock.screen.history.filter.this_day')}}
                    </button>
                </div>
                <div class="btn__select__date">
                    <button class="btn__date btn_next_day">
                        {{__('shop_stock.screen.history.filter.next_day')}}
                    </button>
                </div>
            </div>
        </div>
        <div class="btn__group">
            <div class="selection__wrapper">
                <div>
                    <div class="mb-3">
                        <select name="type_number" class="select__box filter_history_type">
                            <option value="0">
                                {{__('shop_stock.screen.history.select_content.receipt_history')}}
                            </option>
                            <option value="1">
                                {{__('shop_stock.screen.history.select_content.open_history')}}
                            </option>
                            <option value="2">
                                {{__('shop_stock.screen.history.select_content.discard_history')}}
                            </option>
                            <option value="3">
                                {{__('shop_stock.screen.history.select_content.vat_discard_history')}}
                            </option>
                            <option value="4">
                                {{__('shop_stock.screen.history.select_content.move_history')}}
                            </option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <select name="base_number" class="select__box filter_base_number">
                            @foreach($bases as $base)
                                <option value="{{!empty($base['base_number']) ? $base['base_number'] : 0}}">
                                    {{!empty($base['base_name']) ? $base['base_name'] : ''}}
                                </option>
                            @endforeach
                            @if(count($items) < 1)
                                <option value="0">{{__('store_stock.screen.list.null')}}</option>
                            @endif
                        </select>
                    </div>
                    <div>
                        <select name="item_number" class="select__box filter_item_number">
                            @foreach($items as $item)
                                <option value="{{!empty($item['item_number']) ? $item['item_number'] : 0}}">
                                    {{!empty($item['item_name']) ? $item['item_name'] : ''}}
                                </option>
                            @endforeach
                            @if(count($items) < 1)
                                <option value="0">{{__('store_stock.screen.list.null')}}</option>
                            @endif
                        </select>
                    </div>
                    @csrf
                </div>
            </div>
        </div>
    </div>
    <div class="main-content">
        <div class="sc--content sc--store--list">
            <div>
                <div>
                    <div class="main-history-content pb-5">
                        {{--入荷履歴テーブル--}}
                        <table class="table table-receive-achievement-history hidden_table">
                            <thead>
                            <tr>
                                <th>{{__('shop_stock.screen.history.item_number')}}</th>
                                <th>{{__('shop_stock.screen.history.item_name')}}</th>
                                <th>{{__('shop_stock.screen.history.lot_number')}}</th>
                                <th>{{__('shop_stock.screen.history.order_quantity')}}</th>
                                <th>{{__('shop_stock.screen.history.receive_completed_at')}}</th>
                            </tr>
                            </thead>
                        </table>
                        {{--開封履歴テーブル--}}
                        <table class="table mb-0 table-open-achievement-history hidden_table">
                            <thead>
                            <tr>
                                <th>{{__('shop_stock.screen.history.item_number')}}</th>
                                <th>{{__('shop_stock.screen.history.item_name')}}</th>
                                <th>{{__('shop_stock.screen.history.lot_number')}}</th>
                                <th>{{__('shop_stock.screen.history.open_quantity')}}</th>
                                <th>{{__('shop_stock.screen.history.open_date')}}</th>
                            </tr>
                            </thead>
                        </table>
                        {{--廃棄履歴テーブル--}}
                        <table class="table mb-0 table-discard-achievement-history hidden_table">
                            <thead>
                            <tr>
                                <th>{{__('shop_stock.screen.history.item_number')}}</th>
                                <th>{{__('shop_stock.screen.history.item_name')}}</th>
                                <th>{{__('shop_stock.screen.history.lot_number')}}</th>
                                <th>{{__('shop_stock.screen.history.discard_quantity')}}</th>
                                <th>{{__('shop_stock.screen.history.discard_date')}}</th>
                                <th>{{__('shop_stock.screen.history.discard_reason')}}</th>
                            </tr>
                            </thead>
                        </table>
                        {{--バット履歴テーブル--}}
                        <table class="table mb-0 table-vat-discard-achievement-history hidden_table">
                            <thead>
                            <tr>
                                <th>{{__('shop_stock.screen.history.item_number')}}</th>
                                <th>{{__('shop_stock.screen.history.item_name')}}</th>
                                <th>{{__('shop_stock.screen.history.vat_discard_quantity')}}</th>
                                <th>{{__('shop_stock.screen.history.vat_discard_date')}}</th>
                                <th></th>
                            </tr>
                            </thead>
                        </table>
                        {{--移動履歴テーブル--}}
                        <table class="table mb-0 table-move-achievement-history hidden_table">
                            <thead>
                            <tr>
                                <th>{{__('shop_stock.screen.history.item_number')}}</th>
                                <th>{{__('shop_stock.screen.history.item_name')}}</th>
                                <th>{{__('shop_stock.screen.history.individual_number')}}</th>
                                <th>{{__('shop_stock.screen.history.from_base_name')}}</th>
                                <th>{{__('shop_stock.screen.history.to_base_name')}}</th>
                                <th>{{__('shop_stock.screen.history.move_date')}}</th>
                            </tr>
                            </thead>
                        </table>
                        <div class="form-action pt-5">
                            <a href="{{ route('shop_stocks.list') }}" class="action-button cancel-button">
                                {{__('shop_stock.screen.history.button.back')}}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade gz--confirm-modal" id="editVatDiscardModal"
         tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="gz--modal-close" data-dismiss="modal">
                        <img src="{{ asset('/assets/images/close.svg') }}" alt="modal close icon">
                    </button>
                </div>
                <div class="modal-body">
                    <label for="vat_discard_quantity_input" class="d-block mb-3 mt-3">バット廃棄数</label>
                    @csrf
                    <input type="hidden" name="vat_discard_number">
                    <input type="number" step="0.01" min="0" name="vat_discard_quantity" id="vat_discard_quantity_input" class="mb-3">
                </div>
                <div class="modal-footer">
                    <button type="button" class="gz--modal-cancel mr-4" data-dismiss="modal">
                        キャンセル
                    </button>
                    <button type="button" class="gz--modal-submit" onclick="submitEditVatDiscard()">
                        廃棄数を変更する
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('javascript')
    <script src="{{ asset('assets/javascript/shop_stock_history.js') }}"></script>
@endsection
