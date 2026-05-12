@extends('shared.layout')

@section('title')
    {{ __('base.screen.edit.title') }}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/styles/base_edit.css') }}">
@endsection

@section('content')

    <div class="main-content">
        <div class="sc--content sc--base sc--base--edit">
            <div class="row mb-5">
                <div class="col-auto">
                    <h3 class="sc--title">
                        {{ __('base.screen.edit.screen_title') }}
                    </h3>
                </div>
            </div>
            <form class="form--base form--edit" method="post"
                  action="{{ route('base.update', $base['base_number']) }}">
                @csrf
                <div class="form-group mb-4">
                    <div class="row">
                        <div class="col-auto mr-5">
                            <div class="form-element mb-3">
                                <label class="mb-0" for="base--type">
                                    {{ __('base.screen.edit.base_division') }}
                                </label>
                            </div>
                            <div class="form-element">
                                {{ baseDivisionLabel($base['base_div']) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="form-element mb-3">
                                <label class="mb-0" for="base--number">
                                    {{ __('base.screen.edit.base_number') }}
                                </label>
                            </div>
                            <div class="form-element">
                                {{ $base['base_number'] }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group mb-4">
                    <div class="form-element mb-3">
                        <label class="mb-0" for="base--name">
                            {{ __('base.screen.edit.base_name') }}
                        </label>
                    </div>
                    <div class="form-element">
                        <input type="text" id="base--name" name="base_name"
                               value="{{ $base['base_name'] }}" required maxlength="50">
                    </div>
                </div>
                <div class="form-group mb-5">
                    <div class="form-element mb-3">
                        <label class="mb-0" for="base--type">
                            {{ __('base.screen.edit.base_safety_setting') }}
                        </label>
                    </div>
                    <div class="form-element">
                        <select id="base--type" name="safety_stock_flg">
                            @if($base['safety_stock_flg'] === 1)
                                <option value="1">
                                    {{ __('base.screen.edit.base_safety_setting_yes') }}
                                </option>
                                <option value="0">
                                    {{ __('base.screen.edit.base_safety_setting_no') }}
                                </option>
                            @else
                                <option value="0">
                                    {{ __('base.screen.edit.base_safety_setting_no') }}
                                </option>
                                <option value="1">
                                    {{ __('base.screen.edit.base_safety_setting_yes') }}
                                </option>
                            @endif
                        </select>
                    </div>
                </div>
                <div class="form-group mb-5">
                    <div class="form-element mb-3">
                        <label class="mb-0" for="base--type">
                            {{ __('base.screen.edit.base_handling_item') }}
                        </label>
                    </div>
                    <div class="form-element">
                        <ul class="list-unstyled list-inline item--list mb-0">
                            @foreach($base['items'] as $item)
                                <li>
                                    <label class="mb-0">
                                        <input type="checkbox" value="{{ $item['item_number'] }}"
                                               {{ $item['check'] ? 'checked' : '' }}
                                               name="items[{{ $item['item_number'] }}]">
                                        {{ $item['item_name'] }}
                                    </label>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="form-action">
                    <div class="row">
                        <div class="col">
                            <a href="{{ route('base.list') }}" class="action-button cancel-button">
                                {{ __('base.screen.edit.back_button') }}
                            </a>
                            <button type="button" class="action-button confirm-button"
                                    onclick="showConfirmUpdateModal();">
                                {{ __('base.screen.edit.next_button') }}
                            </button>
                        </div>
                        <div class="col text-right">
                            <button type="button" class="delete-button" data-toggle="modal"
                                    data-target="#baseDeleteConfirmModal">
                                {{ __('base.screen.edit.delete_button') }}
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal fade gz--confirm-modal" id="baseEditConfirmModal"
                     tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="gz--modal-close" data-dismiss="modal">
                                    <img src="{{ asset('/assets/images/close.svg') }}" alt="modal close icon">
                                </button>
                            </div>
                            <div class="modal-body">
                                <h3 class="gz--modal-message">
                                    <span class="js--confirm-modal-dynamic-content"></span>
                                    {{ __('base.screen.edit.confirm_modal.confirm_text') }}
                                </h3>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="gz--modal-cancel mr-5"
                                        data-dismiss="modal">
                                    {{ __('base.screen.edit.confirm_modal.cancel_button') }}
                                </button>
                                <button type="submit" class="gz--modal-submit">
                                    {{ __('base.screen.edit.confirm_modal.confirm_button') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade gz--confirm-modal delete-confirm-modal" id="baseDeleteConfirmModal"
         tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="gz--modal-close" data-dismiss="modal">
                        <img src="{{ asset('/assets/images/close.svg') }}" alt="modal close icon">
                    </button>
                </div>
                <div class="modal-body">
                    <h3 class="gz--modal-message">
                        <span>{{ $base['base_name'] }}</span>
                        {{ __('base.screen.edit.delete_modal.confirm_text') }}
                    </h3>
                </div>
                <div class="modal-footer">
                    <button type="button" class="gz--modal-cancel mr-5"
                            data-dismiss="modal">
                        {{ __('base.screen.edit.delete_modal.cancel_button') }}
                    </button>
                    <form method="post" action="{{ route('base.delete', $base['base_number']) }}">
                        @csrf
                        <input type="hidden" name="_method" value="delete">
                        <button type="submit" class="gz--modal-submit">
                            {{ __('base.screen.edit.delete_modal.confirm_button') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('javascript')

    <script type="text/javascript">
        function validateAllInput() {
            var baseNameInput = $('input[name="base_name"]');
            if (baseNameInput.val() === '') {
                baseNameInput.addClass('input__invalid');
            } else {
                baseNameInput.removeClass('input__invalid');
            }
            return $('.input__invalid').length === 0;
        }

        function showConfirmUpdateModal() {
            if(validateAllInput()) {
                $('.js--confirm-modal-dynamic-content').text($('input[name="base_name"]').val());
                $('#baseEditConfirmModal').modal('show');
            }
        }
    </script>

@endsection
