@extends('shared.layout')

@section('title')

    {{ __('factory.screen.simulation.page_title') }}

@endsection

@section('style')

    <link rel="stylesheet" href="{{ asset('assets/styles/factory_simulation.css') }}">

@endsection

@section('content')

    <div class="main-content">
        <div class="sc--content sc--factory sc--factory--simulation position-relative">
            <div class="factory-sticky-header">
                <div class="row mb-5">
                    <div class="col-auto">
                        <h3 class="sc--title">
                            {{ __('factory.screen.simulation.screen_title') }}
                        </h3>
                    </div>
                </div>
                <div class="row simulation__control_action mb-5">
                    <div class="col-2">
                        <select class="js__factory_list" onchange="getSimulationsList()">
                            @foreach($factoryList as $factory)
                                <option value="{{ $factory->base_number }}">
                                    {{ $factory->base_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-2">
                        <select class="js__shop_list" onchange="getSimulationsList()">
                            @foreach($shopList as $shop)
                                <option value="{{ $shop->base_number }}">
                                    {{ $shop->base_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-2">
                        <select class="js__item_list_1" onchange="getSimulationsList()">
                            @foreach($itemList as $item)
                                <option value="{{ $item->item_number }}">
                                    {{ $item->item_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-2">
                        <select class="js__item_list_2" onchange="getSimulationsList()">
                            @foreach($itemList as $item)
                                <option value="{{ $item->item_number }}">
                                    {{ $item->item_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-2">
                        <a class="open__extend_button"
                           target="_blank" href="{{ route('factory.screen.extend') }}">
                            {{ __('factory.screen.simulation.extend') }}
                        </a>
                    </div>
                </div>
            </div>
            <div class="factory-content">
                <div class="page-section mb-5">
                    <table class="table factory-simulation-table">
                        <thead>
                            <tr>
                                <th class="simulation__col_1">
                                    {{ __('factory.screen.simulation.factory.base_name') }}
                                </th>
                                <th class="simulation__col_2">
                                    {{ __('factory.screen.simulation.factory.item_name') }}
                                </th>
                                <th class="simulation__col_3">
                                    {{ __('factory.screen.simulation.factory.lot_number') }}
                                </th>
                                <th class="simulation__col_4">
                                    {{ __('factory.screen.simulation.factory.expired_at') }}
                                </th>
                                <th class="simulation__col_5">
                                    {{ __('factory.screen.simulation.factory.count') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="js__simulation_factory_list">
                            <tr>
                                <td colspan="5" class="text-center">
                                    {{ __('factory.message.simulation.factory.no_data') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="page-section mb-5">
                    <table class="table shop-simulation-table">
                        <thead>
                            <tr>
                                <th class="simulation__col_1">
                                    {{ __('factory.screen.simulation.shop.base_name') }}
                                </th>
                                <th class="simulation__col_2">
                                    {{ __('factory.screen.simulation.shop.item_name') }}
                                </th>
                                <th class="simulation__col_3">
                                    {{ __('factory.screen.simulation.shop.lot_number') }}
                                </th>
                                <th class="simulation__col_4">
                                    {{ __('factory.screen.simulation.shop.expired_at') }}
                                </th>
                                <th class="simulation__col_5">
                                    {{ __('factory.screen.simulation.shop.count') }}
                                </th>
                                <th class="simulation__col_6">
                                    {{ __('factory.screen.simulation.shop.last_week_open') }}
                                </th>
                                <th class="simulation__col_7">
                                    {{ __('factory.screen.simulation.shop.today_open') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="js__simulation_shop_list">
                            <tr>
                                <td colspan="7" class="text-center">
                                    {{ __('factory.message.simulation.shop.no_data') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="row">
                    <div class="col-auto">
                        <a href="{{ route('factory.stock.list') }}" class="back__button">
                            {{ __('factory.screen.simulation.back') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('javascript')

    <script type="text/javascript">
        $( document ).ready(function() {
            getSimulationsList();
        });

        function getSimulationsList() {
            var factoryTableList = $('.js__simulation_factory_list');
            var shopTableList = $('.js__simulation_shop_list');

            $.ajax({
                method: 'GET',
                url: '/factory/get_simulation_list',
                dataType: 'json',
                data: {
                    'factory_number' : $('.js__factory_list').val(),
                    'shop_number' : $('.js__shop_list').val(),
                    'item_number_1' : $('.js__item_list_1').val(),
                    'item_number_2' : $('.js__item_list_2').val(),
                }
            }).done(function (ajaxReturnData) {
                factoryTableList.html('');
                shopTableList.html('');

                var factoryItem1Count = ajaxReturnData.simulationList.factory_item_1.length;
                var factoryItem2Count = ajaxReturnData.simulationList.factory_item_2.length;
                var factoryItemCount = factoryItem1Count + factoryItem2Count;

                ajaxReturnData.simulationList.factory_item_1.forEach(function(simulation, index, array){
                    if(index === 0) {
                        var HTML = '<tr><td rowspan="' + factoryItemCount + '">' + simulation.base_name
                            + '</td><td rowspan="' + factoryItem1Count + '">' + simulation.item_name
                            + '</td><td>' + simulation.lot_number
                            + '</td><td>' + simulation.expired_date
                            + '</td><td>' + simulation.order_quantity
                            + '</td></tr>';
                    } else {
                        var HTML = '<tr><td>' + simulation.lot_number
                            + '</td><td>' + simulation.expired_date
                            + '</td><td>' + simulation.order_quantity
                            + '</td></tr>';
                    }

                    factoryTableList.append(HTML)
                });

                ajaxReturnData.simulationList.factory_item_2.forEach(function(simulation, index, array){
                    if(index === 0) {
                        if(factoryItem1Count === 0) {
                            var HTML = '<tr><td rowspan="' + factoryItemCount + '">' + simulation.base_name + '</td>'
                                +　'<td rowspan="' + factoryItem2Count + '">' + simulation.item_name
                                + '</td><td>' + simulation.lot_number
                                + '</td><td>' + simulation.expired_date
                                + '</td><td>' + simulation.order_quantity
                                + '</td></tr>';
                        } else {
                            var HTML = '<tr><td rowspan="' + factoryItem2Count + '">' + simulation.item_name
                                + '</td><td>' + simulation.lot_number
                                + '</td><td>' + simulation.expired_date
                                + '</td><td>' + simulation.order_quantity
                                + '</td></tr>';
                        }
                    } else {
                        var HTML = '<tr><td>' + simulation.lot_number
                            + '</td><td>' + simulation.expired_date
                            + '</td><td>' + simulation.order_quantity
                            + '</td></tr>';
                    }

                    factoryTableList.append(HTML)
                });

                var shopItem1Count = ajaxReturnData.simulationList.shop_item_1.length;
                var shopItem2Count = ajaxReturnData.simulationList.shop_item_2.length;
                var shopItemCount = shopItem1Count + shopItem2Count;

                ajaxReturnData.simulationList.shop_item_1.forEach(function(simulation, index, array){
                    if(index === 0) {
                        var HTML = '<tr><td rowspan="' + shopItemCount + '">' + simulation.base_name
                            + '</td><td rowspan="' + shopItem1Count + '">' + simulation.item_name
                            + '</td><td>' + simulation.lot_number
                            + '</td><td>' + simulation.expired_date
                            + '</td><td>' + simulation.order_quantity
                            + '</td><td rowspan="' + shopItem1Count + '">'
                            + countWeekOpen(ajaxReturnData.simulationList.shop_item_1)
                            + '</td><td rowspan="' + shopItem1Count + '">'
                            + countDayOpen(ajaxReturnData.simulationList.shop_item_1)
                            + '</td></tr>';
                    } else {
                        var HTML = '<tr><td>' + simulation.lot_number
                            + '</td><td>' + simulation.expired_date
                            + '</td><td>' + simulation.order_quantity
                            + '</td></tr>';
                    }

                    shopTableList.append(HTML)
                });

                ajaxReturnData.simulationList.shop_item_2.forEach(function(simulation, index, array){
                    if(index === 0) {

                        if(shopItem1Count === 0) {
                            var HTML = '<tr><td rowspan="' + shopItemCount + '">' + simulation.base_name
                                + '</td><td rowspan="' + shopItem2Count + '">' + simulation.item_name
                                + '</td><td>' + simulation.lot_number
                                + '</td><td>' + simulation.expired_date
                                + '</td><td>' + simulation.order_quantity
                                + '</td><td rowspan="' + shopItem2Count + '">'
                                + countWeekOpen(ajaxReturnData.simulationList.shop_item_2)
                                + '</td><td rowspan="' + shopItem2Count + '">'
                                + countDayOpen(ajaxReturnData.simulationList.shop_item_2)
                                + '</td></tr>';
                        } else {
                            var HTML = '<tr><td rowspan="' + shopItem2Count + '">' + simulation.item_name
                                + '</td><td>' + simulation.lot_number
                                + '</td><td>' + simulation.expired_date
                                + '</td><td>' + simulation.order_quantity
                                + '</td><td rowspan="' + shopItem2Count + '">'
                                + countWeekOpen(ajaxReturnData.simulationList.shop_item_2)
                                + '</td><td rowspan="' + shopItem2Count + '">'
                                + countDayOpen(ajaxReturnData.simulationList.shop_item_2)
                                + '</td></tr>';
                        }
                    } else {
                        var HTML = '<tr><td>' + simulation.lot_number
                            + '</td><td>' + simulation.expired_date
                            + '</td><td>' + simulation.order_quantity
                            + '</td></tr>';
                    }

                    shopTableList.append(HTML)
                });

            });
        }

        function countWeekOpen(array) {
            var count = 0;
            array.forEach(function(simulation){
                count += parseInt(simulation.week_open, 10)
            });
            return count;
        }

        function countDayOpen(array) {
            var count = 0;
            array.forEach(function(simulation){
                count += parseInt(simulation.today_open, 10)
            });
            return count;
        }
    </script>

@endsection
