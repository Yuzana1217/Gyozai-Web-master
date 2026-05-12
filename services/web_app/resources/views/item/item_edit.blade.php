@extends('shared.layout')

@section('title')
    {{__('item.screen.edit.page_title')}}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/styles/item.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/styles/item_edit.css') }}">
@endsection

@section('content')

    <div class="main-header sticky-header">
        <div class="row">
            <div class="col-auto">
                <h3 class="sc--title">
                    {{__('item.screen.edit.page_title')}}
                </h3>
            </div>
        </div>
    </div>
    <div class="main-content">
        <div class="sc--content sc--item">
            <form class="form--item form--create" action="{{ route('items.update') }}" method="post">
                @csrf
                <div>
                    <div class="content__area">
                        <div class="addition__container">
                            <ul>
                                <li>{{__('item.screen.edit.item_number')}}</li>
                                <li>
                                    <input type="text" name="item_number" class="input__primary edit_item_number"
                                           value="{{ !empty($item) ? $item->item_number : null }}" readonly>
                                </li>
                            </ul>
                            <ul>
                                <li>{{__('item.screen.edit.item_name')}}</li>
                                <li>
                                    <input type="text" name="item_name" class="input__primary input_name"
                                           required maxlength="50" value="{{ !empty($item) ? $item->item_name : null }}">
                                </li>
                                @error('item_name')
                                <div class="mt-2">
                                    <p class="form-error"><small>{{ $message }}</small></p>
                                </div>
                                @enderror
                            </ul>
                            <ul>
                                <li>{{__('item.screen.edit.freshness_days')}}</li>
                                <li class="mr-40">
                                    <div class=" input__container js-normal-addition ">
                                        <input type="number" name="freshness_days" class="input__quantity w-100px"
                                               min="1" value="{{ !empty($item) ? $item->freshness_days : null }}">
                                        <span class="input__unit">日</span>
                                    </div>
                                </li>
                                @error('freshness_days')
                                <div class="mt-2">
                                    <p class="form-error"><small>{{ $message }}</small></p>
                                </div>
                                @enderror
                            </ul>
                            <ul>
                                <li>{{__('item.screen.edit.weight')}}</li>
                                <li>
                                    <div class=" input__container js-normal-addition ">
                                        <input type="number" name="weight" class="input__quantity w-100px"
                                               min="1" value="{{ !empty($item) ? $item->weight : null }}">
                                        <span class="input__unit">kg</span>
                                    </div>
                                </li>
                                @error('weight')
                                <div class="mt-2">
                                    <p class="form-error"><small>{{ $message }}</small></p>
                                </div>
                                @enderror
                            </ul>
                            <ul>
                                <li>ロット</li>
                                <li>
                                    <div class=" input__container js-normal-addition ">
                                        <input type="number" name="package_per_lot" class="input__quantity w-100px"
                                               min="1" value="{{ !empty($item) ? $item->package_per_lot : null }}">
                                        <span class="input__unit">袋</span>
                                    </div>
                                    @error('package_per_lot')
                                        <div class="mt-2">
                                            <p class="form-error"><small>{{ $message }}</small></p>
                                        </div>
                                    @enderror
                                </li>
                            </ul>
                        </div>
                        <div class="main-base-content pb-5">
                            <div class="mb-5">
                                <table class="addition__detail-table">
                                    <thead>
                                        <tr>
                                            <td class="">{{__('item.screen.edit.location_name')}}</td>
                                            <td>{{__('item.screen.edit.safety_stock')}}</td>
                                        </tr>
                                    </thead>
                                    <tbody class="item-table-body">
                                        @foreach($bases as $base)
                                            <tr>
                                                <td class="truncate">{{ $base->base_name }}</td>
                                                <td>
                                                    <div class=" input__container js-normal-addition ">
                                                        <input type="number" class="input__quantity w-150px" min="0"
                                                               name="safety_stock[{{ $base->base_number }}]" value="{{ $base->safety_stock_count }}">
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                            <tr>
                                                <td></td>
                                                <td>
                                                    @error('safety_stock.*')
                                                    <div class="mt-2">
                                                        <p class="form-error"><small>{{ $message }}</small></p>
                                                    </div>
                                                    @enderror
                                                </td>
                                            </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="form-action">
                                <a href="{{ route('items.list') }}" class="action-button cancel-button">
                                    {{__('item.screen.edit.button.back')}}
                                </a>
                                <button type="button" class="action-button confirm-button btn-check-validate">
                                    {{__('item.screen.edit.button.next')}}
                                </button>
                            </div>
                        </div>
                    </div>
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
                                    <span class="js--confirm-modal-dynamic-content modal__item__name"></span>
                                    {{__('item.screen.edit.confirm_modal.confirm_text')}}
                                </h3>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="gz--modal-cancel mr-5"
                                        data-dismiss="modal">
                                    {{__('item.screen.edit.confirm_modal.cancel')}}
                                </button>
                                <button type="submit" class="gz--modal-submit btn_item_submit">
                                    {{__('item.screen.edit.confirm_modal.update')}}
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
    <script src="{{ asset('assets/javascript/item.js') }}"></script>
@endsection
