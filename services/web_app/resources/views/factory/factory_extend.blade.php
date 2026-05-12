@extends('shared.layout')

@section('title')

    {{ __('factory.screen.extend.page_title') }}

@endsection

@section('style')

    <link rel="stylesheet" href="{{ asset('assets/styles/factory_extend.css') }}">

@endsection

@section('content')

    <div class="main-content">
        <div class="sc--content sc--factory sc--factory--extend position-relative">
            <div class="factory-sticky-header">
                <div class="row mb-5">
                    <div class="col-auto">
                        <h3 class="sc--title">
                            {{ __('factory.screen.extend.screen_title') }}
                        </h3>
                    </div>
                </div>
            </div>
            <div class="factory-content">
                <div class="page-section mb-5">
                    <table class="table factory__extend_table text-center mb-0">
                        <thead>
                            <tr>
                                <td></td>
                                @foreach($dayList as $day)
                                    <td>{{ $day }}</td>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($shopList as $shop)
                                <tr>
                                    <td>{{ $shop->base_name }}</td>
                                    <td><textarea></textarea></td>
                                    <td><textarea></textarea></td>
                                    <td><textarea></textarea></td>
                                    <td><textarea></textarea></td>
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

    </script>

@endsection
