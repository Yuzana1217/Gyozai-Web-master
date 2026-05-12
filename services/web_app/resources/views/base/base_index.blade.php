@extends('shared.layout')

@section('title')
    {{ __('base.screen.list.page_title') }}
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/styles/base_index.css') }}">
@endsection

@section('content')

    <div class="main-header sticky-header">
        <div class="row mb-5">
            <div class="col-auto">
                <h3 class="sc--title">
                    {{ __('base.screen.list.screen_title') }}
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-auto">
                <a href="{{ route('base.create') }}" class="gz--button-primary button--oval">
                    {{ __('base.screen.list.create_base_button') }}
                </a>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="sc--content sc--base--list">
            <div>
                <div>
                    <table class="table mb-0" id="table__base_list">
                        <thead>
                            <tr>
                                <th scope="col">
                                    {{ __('base.screen.list.base_number') }}
                                </th>
                                <th scope="col">
                                    {{ __('base.screen.list.base_division') }}
                                </th>
                                <th scope="col">
                                    {{ __('base.screen.list.base_name') }}
                                </th>
                                <th scope="col">
                                    {{ __('base.screen.list.base_safety_setting') }}
                                </th>
                                <th scope="col">
                                    {{ __('base.screen.list.base_handling_item') }}
                                </th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($baseList as $base)
                                <tr>
                                    <td> {{ $base->base_number }} </td>
                                    <td> {{ baseDivisionLabel($base->base_div) }} </td>
                                    <td> {{ $base->base_name }} </td>
                                    <td>
                                        {{ $base->safety_stock_flg
                                        ? __('base.message.list.safety_stock_yes')
                                        : __('base.message.list.safety_stock_no') }}
                                    </td>
                                    <td>
                                        {{ implode ('、', array_map(
                                            static function($item) { return $item['item_name']; },
                                            $base->items)) }}
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('base.edit', $base->base_number) }}"
                                            class="gz--button-detail-primary button--square">
                                            {{ __('base.screen.list.edit_button') }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('javascript')

    <script type="text/javascript">
        var tableBaseList = $('#table__base_list').DataTable({
            'paging': false,
            'info': false,
            'searching': false,
            'columnDefs': [
                {
                    'targets': [ 5 ],
                    'orderable': false
                }
            ],
            'language': {
                'emptyTable': '{{ __('base.message.list.no_data') }}'
            }
        });

        tableBaseList.column( '0' ).order( 'asc' ).draw()
    </script>

@endsection
