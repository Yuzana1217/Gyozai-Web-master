@extends('shared.layout')

@section('title')
    {{__('discard.screen.list.page_title')}}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/styles/discard_index.css') }}">
@endsection

@section('content')

    <div class="main-header sticky-header">
        <div class="row mb-5">
            <div class="col-auto">
                <h3 class="sc--title">
                    {{__('discard.screen.list.screen_title')}}
                </h3>
            </div>
        </div>
        <div class="selection__wrapper">
            <div>
                <a href="{{ route('discard.shop_stock') }}" class="gz--button-primary button--oval">
                    {{__('discard.screen.list.button.discard_by_lot_number')}}
                </a>
            </div>
            <div class="btn-discard-history">
                <a href="{{ route('discard.history') }}" class="btn__next">
                    {{__('discard.screen.list.button.discard_history')}}
                </a>
            </div>
        </div>

    </div>
    <div class="main-content">
        <div class="sc--content">
            <div class="pb-5 main-discard-content">
                <div>
                    <table class="table table-receive-achievement">
                        <thead>
                        <tr>
                            <th>{{__('discard.screen.list.item_number')}}</th>
                            <th>{{__('discard.screen.list.item_name')}}</th>
                            <th>{{__('discard.screen.list.lot_number')}}</th>
                            <th>{{__('discard.screen.list.stock_quantity')}}</th>
                            <th>{{__('discard.screen.list.base_name')}}</th>
                            <th>{{__('discard.screen.list.expired_date')}}</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('javascript')
    <script src="{{ asset('assets/javascript/discard.js') }}"></script>
@endsection
