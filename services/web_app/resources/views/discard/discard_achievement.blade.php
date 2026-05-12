@extends('shared.layout')

@section('title')
    {{__('discard.screen.achievement.page_title')}}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/styles/discard_achievement.css') }}">
@endsection

@section('content')

    <div class="main-header sticky-header">
        <div class="row">
            <div class="col-auto">
                <h3 class="sc--title">
                    {{__('discard.screen.achievement.screen_title')}}
                </h3>
            </div>
        </div>
    </div>
    <div class="main-content">
        <div class="sc--content sc--store--list">
            <form class="form-discard-achievements" action="{{ route('discard.shop_stocks') }}" method="post">
                @csrf
                <div class="mb-3">
                    <h4>{{__('discard.screen.achievement.lot_number')}}</h4>
                </div>
                <div class="btn__group pb-5">
                    <div class="selection__wrapper">
                        <div class="select_stock">
                            <select name="production_order_number" class="select__box filter_discard_achievement">
                                @forelse($productionAchievements as $productionAchievement)
                                    <option value="{{
                                    $productionAchievement['production_date'] . '_'
                                    . $productionAchievement['serial_number'] . '_'
                                    . $productionAchievement['base_number']
                                    }}">
                                            {{ $productionAchievement['lot_number'] }}
                                    </option>
                                @empty
                                    <option value="">{{__('discard.screen.achievement.none')}}</option>
                                @endforelse
                            </select>
                            <input name="production_date" hidden>
                            <input name="serial_number" hidden>
                            <input name="base_number" hidden>
                        </div>
                    </div>
                </div>
                <div class="main-base-content pb-5">
                    <div>
                        <div class="pb-4">
                            <h4>
                                このロット番号の商品がある拠点
                            </h4>
                        </div>
                        <table class="table max-height-500 mb-0 table-discard-achievement">
                            <thead>
                            <tr>
                                <th width="35%">{{__('discard.screen.achievement.base_name')}}</th>
                                <th>{{__('discard.screen.achievement.store_quantity')}}</th>
                            </tr>
                            </thead>
                        </table>
                        <div class="form-action pt-5">
                            <a href="{{ route('discard.list') }}" class="action-button cancel-button">
                                {{__('discard.screen.achievement.button.back')}}
                            </a>
                            <button type="button" class="action-button confirm-button btn-check-validate">
                                {{__('discard.screen.achievement.button.next')}}
                            </button>
                        </div>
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
                                    <span class="js--confirm-modal-dynamic-content">
                                        {{__('discard.screen.achievement.confirm_modal.confirm_text')}}
                                    </span>
                                </h3>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="gz--modal-cancel mr-5" data-dismiss="modal">
                                    {{__('discard.screen.achievement.confirm_modal.cancel_button')}}
                                </button>
                                <button type="submit" class="gz--modal-submit btn_item_submit">
                                    {{__('discard.screen.achievement.confirm_modal.confirm_button')}}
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
    <script src="{{ asset('assets/javascript/discard_achievement.js') }}"></script>
@endsection
