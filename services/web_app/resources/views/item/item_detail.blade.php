@extends('shared.layout')

@section('title')
    {{__('item.screen.detail.page_title')}}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/styles/item.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/styles/item_detail.css') }}">
@endsection

@section('content')

    <div class="main-header sticky-header">
        <div class="row">
            <div class="col-auto">
                <h3 class="sc--title">
                    {{__('item.screen.detail.page_title')}}
                </h3>
            </div>
        </div>
    </div>
    <div class="main-content">
        <div class="sc--content sc--item sc--item--list">
            <div class="row pb-3">
                <div class="col-12">
                    <table class="table mb-0">
                        <thead>
                        <tr>
                            <th scope="col" width="15%">
                                {{__('item.screen.detail.item_number')}}
                            </th>
                            <th scope="col" width="30%">
                                {{__('item.screen.detail.item_name')}}
                            </th>
                            <th scope="col" width="15%">
                                {{__('item.screen.detail.freshness_days')}}
                            </th>
                            <th scope="col">
                                {{__('item.screen.detail.weight')}}
                            </th>
                            <th scope="col">
                                ロット
                            </th>
                        </tr>
                        </thead>
                        <tbody class="item-table-body">
                            <tr>
                                <td> {{ $item->item_number }} </td>
                                <td> {{ $item->item_name }} </td>
                                <td> {{ $item->freshness_days . __('item.screen.list.unit.day') }} </td>
                                <td> {{ $item->weight . 'kg' }} </td>
                                <td> {{ $item->package_per_lot . '袋' }} </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-12 main-base-content pb-5">
                    <h4 class="mb-4 mt-5">
                        <b>{{__('item.screen.detail.bases_of_item')}}</b>
                    </h4>
                    <div class="mb-5">
                        <table class="table" id="item-bases-table">
                            <thead>
                            <tr>
                                <th scope="col" width="15%">
                                    {{__('item.screen.detail.base_div')}}
                                </th>
                                <th scope="col" width="30%">
                                    {{__('item.screen.detail.location_name')}}
                                </th>
                                <th scope="col">
                                    {{__('item.screen.detail.safety_stock')}}
                                </th>
                            </tr>
                            </thead>
                            <tbody class="item-table-body">
                            @forelse($bases as $base)
                                <tr>
                                    <td> {{ baseDivisionLabel($base->base_div) }} </td>
                                    <td> {{ $base->base_name }} </td>
                                    <td> {{ $base->safety_stock_count }} </td>
                                    <td></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        {{ __('item.message.list.no_data') }}
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="form-action">
                        <a href="{{ route('items.list') }}" class="action-button cancel-button">
                            {{__('item.screen.detail.button.back')}}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('javascript')

@endsection
