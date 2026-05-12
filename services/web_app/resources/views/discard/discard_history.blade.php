@extends('shared.layout')

@section('title')
    {{__('discard.screen.history.page_title')}}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/styles/shop_stock.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/styles/discard_history.css') }}">
@endsection

@section('content')

    <div class="main-header sticky-header">
        <div class="row">
            <div class="col-auto">
                <h3 class="sc--title">
                    {{__('discard.screen.history.screen_title')}}
                </h3>
            </div>
        </div>
        <div class="discard__filter">
            <div class="d-flex">
                <div class="show__current__date">
                    <span>{{ $now->year }}</span>
                    {{__('discard.screen.history.filter.year')}}
                    <span>{{ $now->month > 9 ? $now->month : '0' . $now->month }}</span>
                    {{__('discard.screen.history.filter.month')}}
                    <span>{{ $now->day > 9 ? $now->day : '0' . $now->day }}</span>
                    {{__('discard.screen.history.filter.day')}}
                </div>
                <input class="show__current__date_input" value="{{ $now->format('Y-m-d') }}" name="start_date" hidden>
                <div class="btn__select__date mr-2">
                    <button class="btn__date btn_previous_day">
                        {{__('discard.screen.history.filter.previous_day')}}
                    </button>
                </div>
                <div class="btn__select__date mr-2">
                    <button class="btn__date btn_current_day">
                        {{__('discard.screen.history.filter.this_day')}}
                    </button>
                </div>
                <div class="btn__select__date">
                    <button class="btn__date btn_next_day">
                        {{__('discard.screen.history.filter.next_day')}}
                    </button>
                </div>
            </div>
        </div>
        <div class="btn__group">
            <div class="selection__wrapper">
                <div class="select_stock">
                    <select name="item_number" class="select__box filter_discard_history">
                        @forelse($discardItems as $item)
                            <option value="{{ $item['item_number'] }}">{{ $item['item_name'] }}</option>
                        @empty
                            <option value="">
                                {{__('discard.screen.history.none')}}
                            </option>
                        @endforelse
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="main-content">
        <div class="sc--content sc--store--list">
            <div class="pb-5 main-discard-history">
                <div>
                    <table class="table table-discard-achievement pb-3">
                        <thead>
                        <tr>
                            <th>{{__('discard.screen.history.item_number')}}</th>
                            <th>{{__('discard.screen.history.item_name')}}</th>
                            <th>{{__('discard.screen.history.lot_number')}}</th>
                            <th>{{__('discard.screen.history.discard_quantity')}}</th>
                            <th>{{__('discard.screen.history.base_name')}}</th>
                            <th>{{__('discard.screen.history.discard_date')}}</th>
                            <th>{{__('discard.screen.history.discard_reason')}}</th>
                        </tr>
                        </thead>
                    </table>
                    <div class="form-action pt-5">
                        <a href="{{ route('discard.list') }}" class="action-button cancel-button">
                            {{__('discard.screen.history.button.back')}}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('javascript')
    <script src="{{ asset('assets/javascript/discard_history.js') }}"></script>
@endsection
