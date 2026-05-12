@extends('shared.layout')

@section('title')
    {{__('item.screen.list.page_title')}}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/styles/item_index.css') }}">
@endsection

@section('content')

    <div class="main-header sticky-header">
        <div class="row mb-5">
            <div class="col-auto">
                <h3 class="sc--title">
                    {{__('item.screen.list.page_title')}}
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-auto">
                <a href="{{ route('items.create') }}" class="gz--button-primary button--oval">
                    {{__('item.screen.list.create_item_button')}}
                </a>
            </div>
        </div>
    </div>
    <div class="main-content">
        <div class="sc--content sc--item--list">
            <div>
                <div>
                    <table class="table mb-0 table-list-items">
                        <thead>
                            <tr>
                                <th scope="col">
                                    {{__('item.screen.list.item_number')}}
                                </th>
                                <th scope="col">
                                    {{__('item.screen.list.item_name')}}
                                </th>
                                <th scope="col">
                                    {{__('item.screen.list.freshness_days')}}
                                </th>
                                <th scope="col">
                                    {{__('item.screen.list.weight')}}
                                </th>
                                <th scope="col">
                                    {{__('item.screen.list.package_per_lot')}}
                                </th>
                                <th scope="col">
                                    {{__('item.screen.list.inStock')}}
                                </th>
                                <th></th>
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
                                <span class="js--confirm-modal-dynamic-content modal__item__name"></span>
                                {{__('item.screen.list.confirm_modal.confirm_text')}}
                            </h3>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="gz--modal-cancel mr-5"
                                    data-dismiss="modal">
                                {{__('item.screen.list.confirm_modal.cancel')}}
                            </button>
                            <button type="submit" class="gz--modal-submit btn-confirm-delete">
                                {{__('item.screen.list.confirm_modal.delete')}}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('javascript')
    <script src="{{ asset('assets/javascript/item.js') }}"></script>
@endsection
