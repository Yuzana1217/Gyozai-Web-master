@extends('shared.layout')

@section('title')
    {{__('delivery.screen.list.page_title')}}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/styles/shop_stock.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/styles/delivery_index.css') }}">
@endsection

@section('content')

    <div class="main-header sticky-header">
        <div class="row">
            <div class="col-auto">
                <h3 class="sc--title">
                    {{__('delivery.screen.list.screen_title')}}
                </h3>
            </div>
        </div>
        <div class="discard__filter">
            <div class="d-flex">
                <div class="show__current__date">
                    <span>{{ $now->year }}</span>{{__('delivery.screen.list.filter.year')}}
                    <span>{{ $now->month > 9 ? $now->month : '0' . $now->month }}</span>{{__('delivery.screen.list.filter.month')}}
                    <span>{{ $now->day > 9 ? $now->day : '0' . $now->day }}</span>{{__('delivery.screen.list.filter.day')}}
                </div>
                <input class="show__current__date_input" value="{{ $now->format('Y-m-d') }}" name="start_date" hidden>
                <div class="btn__select__date mr-2">
                    <button class="btn__date btn_previous_day">
                        {{__('delivery.screen.list.filter.previous_day')}}
                    </button>
                </div>
                <div class="btn__select__date mr-2">
                    <button class="btn__date btn_current_day">
                        {{__('delivery.screen.list.filter.this_day')}}
                    </button>
                </div>
                <div class="btn__select__date">
                    <button class="btn__date btn_next_day">
                        {{__('delivery.screen.list.filter.next_day')}}
                    </button>
                </div>
            </div>
        </div>
        <div>
            <div>
                <div class="mb-3">
                    <select name="delivery_status" class="select__box filter_delivery_type">
                        <option value="delivery_orders" {{ !$status || $status == 'delivery_orders' ? 'selected' : '' }}>
                            {{__('delivery.screen.list.delivery_order')}}
                        </option>
                        <option value="send_achievements" {{ $status == 'send_achievements' ? 'selected' : '' }}>
                            {{__('delivery.screen.list.send_achievements')}}
                        </option>
                        <option value="receive_achievements">
                            {{__('delivery.screen.list.receive_achievements')}}
                        </option>
                    </select>
                </div>
                <div>
                    <select name="item_number" class="select__box filter_item_number">
                        @forelse($items as $item)
                            <option value="{{ $item['item_number'] }}" {{ $item['item_number'] == $itemNumber ? 'selected' : '' }}>
                                {{ !empty($item['item_name']) ? $item['item_name'] : '' }}
                            </option>
                        @empty
                            <option value="0">
                                {{__('delivery.screen.list.none')}}
                            </option>
                        @endforelse
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="main-content">
        <div class="sc--content">
            <form method="POST" action="{{ route('deliveries.delete') }}" id="delete_achievement">
                @csrf
            <div class="pb-5 main-delivery-content">
                <div>
                    {{--出荷処理待ちテーブル--}}
                    <table class="table table-delivery hidden_table" id="delivery_orders">
                        <thead>
                        <tr>
                            <th>{{__('delivery.screen.list.item_number')}}</th>
                            <th>{{__('delivery.screen.list.item_name')}}</th>
                            <th>{{__('delivery.screen.list.lot_number')}}</th>
                            <th>{{__('delivery.screen.list.order_quantity')}}</th>
                            <th>{{__('delivery.screen.list.receive_base_name')}}</th>
                            <th>{{__('delivery.screen.list.ordered_at')}}</th>
                            <th>{{__('delivery.screen.list.read_at')}}</th>
                            <th width="15%"></th>
                        </tr>
                        </thead>
                    </table>
                    {{--配送中テーブル--}}
                    <table class="table table-delivery hidden_table" id="send_achievements">
                        <thead>
                        <tr>
                            <th>{{__('delivery.screen.list.item_number')}}</th>
                            <th>{{__('delivery.screen.list.item_name')}}</th>
                            <th>{{__('delivery.screen.list.lot_number')}}</th>
                            <th>{{__('delivery.screen.list.order_quantity')}}</th>
                            <th>{{__('delivery.screen.list.receive_base_name')}}</th>
                            <th>{{__('delivery.screen.list.send_completed_at')}}</th>
                            <th width="15%"></th>
                        </tr>
                        </thead>
                    </table>
                    {{--配送済テーブル--}}
                    <table class="table table-delivery hidden_table" id="receive_achievements">
                        <thead>
                        <tr>
                            <th>{{__('delivery.screen.list.item_number')}}</th>
                            <th>{{__('delivery.screen.list.item_name')}}</th>
                            <th>{{__('delivery.screen.list.lot_number')}}</th>
                            <th>{{__('delivery.screen.list.order_quantity')}}</th>
                            <th>{{__('delivery.screen.list.receive_base_name')}}</th>
                            <th>{{__('delivery.screen.list.receive_completed_at')}}</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
                <div class="modal fade gz--confirm-modal delete-confirm-modal confirm__modal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="gz--modal-close" data-dismiss="modal">
                                <img src="{{ asset('/assets/images/close.svg') }}" alt="modal close icon">
                            </button>
                        </div>
                        <div class="modal-body">
                            <h3 class="gz--modal-message">
                                <span class="js--confirm-modal-dynamic-content modal__move__item">
                                    {{__('delivery.screen.list.confirm_modal.confirm_text')}}
                                </span>
                            </h3>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="gz--modal-cancel mr-5"
                                    data-dismiss="modal">
                                {{__('delivery.screen.list.confirm_modal.cancel_button')}}
                            </button>
                            <button type="submit" class="gz--modal-submit btn-confirm-delete">
                                {{__('delivery.screen.list.confirm_modal.confirm_button')}}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            </form>
        </div>
    </div>

@endsection

@section('javascript')
    <script src="{{ asset('assets/javascript/delivery.js') }}"></script>
@endsection
