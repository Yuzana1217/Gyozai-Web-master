<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=1500">
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title> @yield('title') </title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/noty/3.1.4/noty.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css">
        <link rel="stylesheet" href="{{ asset('assets/styles/application.css') }}">
        <link rel="stylesheet" href="//cdn.datatables.net/1.10.7/css/jquery.dataTables.min.css">
        @yield('style')
    </head>
    <body>
        <div class="dashboard-wrap">
            @include('shared/sidebar')
            @include('shared/header')

            <div class="dashboard-content">
                @yield('content')
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
        <script src="//cdn.datatables.net/1.10.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/noty/3.1.4/noty.js"></script>
        <script src="{{ asset('assets/javascript/application.js') }}"></script>
        @yield('javascript')

        <script>
            @foreach(session()->get('flash') ?? [] as $flashKey => $flashMessage)
                new Noty({
                    text: '{{ $flashMessage }}',
                    type: '{{ $flashKey }}',
                    theme: 'metroui',
                    layout: 'topRight',
                    timeout: 5000,
                    progressBar: true,
                    animation   : {
                        open : 'animated bounceInRight',
                        close: 'animated bounceOutRight'
                    }
                }).show();
            @endforeach

        </script>
    </body>
</html>
