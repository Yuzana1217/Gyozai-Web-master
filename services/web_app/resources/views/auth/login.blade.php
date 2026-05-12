<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=1500">
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title> {{ __('auth.screen.login.title') }} </title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
        <link rel="stylesheet" href="{{ asset('assets/styles/application.css') }}">
    </head>
    <body>
        <div class="login-screen">
            <div class="container">
                <div class="row justify-content-center vh-100">
                    <div class="col-5 align-self-center text-center">
                        <div class="row">
                            <div class="col-12">
                                <img src="{{ asset('assets/images/login-logo.png') }}" alt="Gyozai Logo" class="login-logo">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <form action="{{ route('login') }}" method="post" class="login-form">
                                    @csrf
                                    <div class="form-group login-input-id">
                                        <input type="text" placeholder="{{ __('auth.screen.login.login_id') }}" required
                                               name="login_id" value="{{ old('login_id') }}" class="form-control login-input-id">
                                    </div>
                                    <div class="form-group login-input-password">
                                        <input type="password" placeholder="{{ __('auth.screen.login.password') }}" required
                                               name="password" class="form-control">
                                    </div>
                                    @error('login_id')
                                        <div class="error-message">
                                            <span>{{ $message }}</span>
                                        </div>
                                    @enderror
                                    <div class="form-group">
                                        <button type="submit" class="login-button">
                                            {{ __('auth.screen.login.button') }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="login-send-mail">
                                    <button type="button" class="send-mail-button" onclick="sendEmail()">
                                        {{ __('auth.screen.login.send_password_via_email') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
        <script src="{{ asset('assets/javascript/application.js') }}"></script>
    </body>
</html>
