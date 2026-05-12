@extends('shared.layout')

@section('title')
    {{__('shop_stock.screen.move.page_title')}}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/styles/shop_stock.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/styles/shop_stock_move.css') }}">
@endsection

@section('content')

    <div class="main-content">
        <div class="sc--content sc--store--list sc--store--move">
            <div class="row mb-5">
                <div class="col-auto">
                    <h3 class="sc--title">{{__('shop_stock.screen.move.screen_title')}}</h3>
                </div>
            </div>

            <form method="post" action="{{route('shop_stocks.move_update')}}">
                @csrf
                <div class="d-flex">
                    <div class="selection__wrapper d-flex flex-column mb-5">
                        <h4 for="#" class="pb-3">{{__('shop_stock.screen.move.to_base_name')}}</h4>
                        <select name="to_base_number" class="select__box">
                            @forelse($toBases as $base)
                                <option value="{{$base->base_number}}">{{$base->base_name}}</option>
                            @empty
                                <option value="">なし</option>
                            @endforelse
                        </select>
                    </div>
                </div>
                <div>
                    <div class="pb-4">
                        {{__('shop_stock.screen.move.move_store') . '（' . __('shop_stock.screen.move.lot_number') . ': '}}
                        <label class="lot_number">{{!empty($requestData['lot_number']) ? $requestData['lot_number'] : ''}}</label>）
                    </div>
                </div>
                <div class="d-flex flex-column mb-5">
                    <div class="checkbox__wrapper">
                        <div>
                            <label class="checkbox__item">
                                {{__('shop_stock.screen.move.select_all')}}
                                <input type="checkbox" id="all-sequential-number">
                                <span class="check_mark"></span>
                            </label>
                        </div>
                        @foreach($sequentialNumbers as $sequentialNumber)
                            <label for="{{$sequentialNumber}}" class="checkbox__item">
                                {{$sequentialNumber}}
                                <input type="checkbox" id="{{$sequentialNumber}}" class="sequential_number"
                                       value={{$sequentialNumber}} name="sequential_number[{{$sequentialNumber}}]">
                                <span class="check_mark"></span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <input name="item_name" type="text" value="{{!empty($requestData['item_name']) ? $requestData['item_name'] : ''}}" hidden>
                <input name="from_base_number" type="text" value="{{!empty($requestData['base_number']) ? $requestData['base_number'] : ''}}" hidden>
                <input name="from_base_name" type="text" value="{{!empty($requestData['base_name']) ? $requestData['base_name'] : ''}}" hidden>
                <input name="lot_number" type="text"
                       value="{{!empty($requestData['lot_number']) ? $requestData['lot_number'] : ''}}"
                       hidden>
                <div class="form-action">
                    <a href="{{ route('shop_stocks.list') }}" class="action-button cancel-button">
                        {{__('shop_stock.screen.move.button.back')}}
                    </a>
                    <button type="button" class="action-button confirm-button btn-check-validate">
                        {{__('shop_stock.screen.move.button.next')}}
                    </button>
                </div>
                <div class="modal fade gz--confirm-modal confirm__modal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="gz--modal-close" data-dismiss="modal">
                                    <img src="{{ asset('/assets/images/close.svg') }}" alt="modal close icon">
                                </button>
                            </div>
                            <div class="modal-body">
                                <h3 class="gz--modal-message">
                                    <span class="js--confirm-modal-dynamic-content modal__move__item"></span>
                                </h3>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="gz--modal-cancel mr-5"
                                        data-dismiss="modal">
                                    {{__('shop_stock.screen.move.button.cancel')}}
                                </button>
                                <button type="submit" class="gz--modal-submit btn_item_submit">
                                    {{__('shop_stock.screen.move.button.move_achievement')}}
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
    <script src="{{ asset('assets/javascript/shop_stock.js') }}"></script>
@endsection
