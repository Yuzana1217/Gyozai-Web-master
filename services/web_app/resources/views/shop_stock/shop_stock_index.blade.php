@extends('shared.layout')

@section('title')
    {{__('shop_stock.screen.list.page_title')}}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/styles/shop_stock.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/styles/shop_stock_index.css') }}">
@endsection

@section('content')

    <div class="main-header sticky-header">
        <div class="row">
            <div class="col-auto">
                <h3 class="sc--title">
                    {{__('shop_stock.screen.list.screen_title')}}
                </h3>
            </div>
        </div>
        <div class="selection__wrapper mt-4">
            <div>
                <div class="mb-3">
                    <select name="base_number" class="select__box filter_base_name">
                        @foreach($bases as $base)
                            <option value="{{ !empty($base['base_number']) ? $base['base_number'] : 0 }}">
                                {{ !empty($base['base_name']) ? $base['base_name'] : '' }}
                            </option>
                        @endforeach
                        @if(count($bases) < 1)
                            <option value="0">{{__('shop_stock.screen.list.null')}}</option>
                        @endif
                    </select>
                </div>
                <div>
                    <select name="item_number" class="select__box filter_item_name">
                        @foreach($items as $item)
                            <option value="{{ !empty($item['item_number']) ? $item['item_number'] : 0 }}">
                                {{ !empty($item['item_name']) ? $item['item_name'] : '' }}
                            </option>
                        @endforeach
                        @if(count($items) < 1)
                            <option value="0">{{__('shop_stock.screen.list.null')}}</option>
                        @endif
                    </select>
                </div>
                @csrf
            </div>
            <div class="btn-achievement-history">
                <a href="{{ route('shop_stocks.history') }}" class="btn__next">
                    {{__('shop_stock.screen.list.button.store_history')}}
                </a>
            </div>
        </div>
    </div>
    <div class="main-content">
        <div class="sc--content sc--store--list">
            <h4 class="ml-4 mb-4 mr-4">
                {{__('shop_stock.screen.list.table_name')}}
            </h4>
            <div class="pb-5 main-achievement-content">
                <div>
                    <table class="table max-height-500 mb-0 table-achievement">
                        <thead>
                        <tr>
                            <th>{{__('shop_stock.screen.list.item_number')}}</th>
                            <th>{{__('shop_stock.screen.list.item_name')}}</th>
                            <th>{{__('shop_stock.screen.list.lot_number')}}</th>
                            <th>{{__('shop_stock.screen.list.stock_quantity')}}</th>
                            <th>{{__('shop_stock.screen.list.expired_date')}}</th>
                            <th>{{__('shop_stock.screen.list.arrival_date')}}</th>
                            <th></th>
                        </tr>
                        </thead>
                    </table>
                    <div class="stock_summary">
                        <div class="safe_stock">
                            <span>{{__('shop_stock.screen.list.safety_stock')}}</span>
                            <div class="total-safety-stock"></div>
                            <span>{{__('shop_stock.screen.list.unit')}}</span>
                        </div>
                        <div class="total_inventory">
                            <span>{{__('shop_stock.screen.list.total_stock')}}</span>
                            <div class="quantity-block factory__stock total-order-quantity"></div>
                            <span>{{__('shop_stock.screen.list.unit')}}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('javascript')
    <script src="{{ asset('assets/javascript/shop_stock.js') }}"></script>
@endsection
