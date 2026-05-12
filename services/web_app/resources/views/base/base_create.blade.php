@extends('shared.layout')

@section('title')
    {{ __('base.screen.create.title') }}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/styles/base_create.css') }}">
@endsection

@section('content')

    <div class="main-content">
        <div class="sc--content sc--base sc--base--create">
            <div class="row mb-5">
                <div class="col-auto">
                    <h3 class="sc--title">
                        {{ __('base.screen.create.screen_title') }}
                    </h3>
                </div>
            </div>
            <form class="form--base form--create" action="{{ route('base.store') }}" method="post">
                @csrf
                <div class="form-group mb-4">
                    <div class="row">
                        <div class="col-auto mr-5">
                            <div class="form-element mb-3">
                                <label class="mb-0" for="base--type">
                                    {{ __('base.screen.create.base_division') }}
                                </label>
                            </div>
                            <div class="form-element">
                                <select id="base--type" name="base_div" required>
                                    <option value="2">
                                        {{ __('base.screen.create.base_factory_label') }}
                                    </option>
                                    <option value="3">
                                        {{ __('base.screen.create.base_shop_label') }}
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="form-element mb-3">
                                <label class="mb-0" for="base--number">
                                    {{ __('base.screen.create.base_number') }}
                                </label>
                            </div>
                            <div class="form-element">
                                <input type="text" id="base--number" required pattern="[a-zA-Z0-9]+" minlength="2"
                                       maxlength="2" name="base_number" value="{{ old('base_number') }}"
                                       oninput="this.value = this.value.replace(/[^a-zA-Z0-9]/g, '').substring(0, 2)"
                                       onkeyup="validateAllInput()">
                            </div>
                            @error('base_number')
                                <div class="mt-2">
                                    <p class="form-error">{{ $message }}</p>
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="form-group mb-4">
                    <div class="form-element mb-3">
                        <label class="mb-0" for="base--name">
                            {{ __('base.screen.create.base_name') }}
                        </label>
                    </div>
                    <div class="form-element">
                        <input type="text" id="base--name" name="base_name" required maxlength="50"
                               value="{{ old('base_name') }}" onkeyup="validateAllInput()">
                    </div>
                    @error('base_name')
                        <div class="mt-2">
                            <p class="form-error">{{ $message }}</p>
                        </div>
                    @enderror
                </div>
                <div class="form-group mb-5">
                    <div class="form-element mb-3">
                        <label class="mb-0" for="base--safety-stock">
                            {{ __('base.screen.create.base_safety_setting') }}
                        </label>
                    </div>
                    <div class="form-element">
                        <select id="base--safety-stock" name="safety_stock_flg">
                            <option value="1">
                                {{ __('base.screen.create.base_safety_setting_yes') }}
                            </option>
                            <option value="0">
                                {{ __('base.screen.create.base_safety_setting_no') }}
                            </option>
                        </select>
                    </div>
                </div>
                <div class="form-group mb-5">
                    <div class="form-element mb-3">
                        <label class="mb-0">
                            {{ __('base.screen.create.base_handling_item') }}
                        </label>
                    </div>
                    <div class="form-element">
                        <ul class="list-unstyled list-inline item--list mb-0">
                            @foreach($itemList as $item)
                                <li>
                                    <label class="mb-0">
                                        <input type="checkbox" value="{{ $item['item_number'] }}"
                                               name="items[{{ $item['item_number'] }}]">
                                        {{ $item['item_name'] }}
                                    </label>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="form-action">
                    <a href="{{ route('base.list') }}" class="action-button cancel-button">
                        {{ __('base.screen.create.back_button') }}
                    </a>
                    <button type="button" class="action-button confirm-button js__show_confirm_modal" onclick="showConfirmModal();">
                        {{ __('base.screen.create.next_button') }}
                    </button>
                </div>

                <div class="modal fade gz--confirm-modal" id="baseCreateConfirmModal"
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
                                    {{ __('base.screen.create.confirm_modal.confirm_text') }}
                                </h3>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="gz--modal-cancel mr-5"
                                        data-dismiss="modal">
                                    {{ __('base.screen.create.confirm_modal.cancel_button') }}
                                </button>
                                <button type="submit" class="gz--modal-submit">
                                    {{ __('base.screen.create.confirm_modal.confirm_button') }}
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

    <script type="text/javascript">
        function validateAllInput() {
            var baseNumberInput = $('input[name="base_number"]');
            var baseNameInput = $('input[name="base_name"]');

            if (baseNumberInput.val() === '') {
                baseNumberInput.addClass('input__invalid');
            } else {
                baseNumberInput.removeClass('input__invalid');
            }

            if (baseNameInput.val() === '') {
                baseNameInput.addClass('input__invalid');
            } else {
                baseNameInput.removeClass('input__invalid');
            }

            return $('.input__invalid').length === 0;
        }

        function showConfirmModal() {
            if(validateAllInput()) {
                $('.js--confirm-modal-dynamic-content').text($('input[name="base_name"]').val());
                $('#baseCreateConfirmModal').modal('show');
            }
        }
    </script>

@endsection
