@extends('layouts.app')

@section('title', 'Login')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card mx-auto" style="width: 30rem; border-radius: 15px">
                    <div class="card-title mt-5 mx-auto">
                        <img src="{{ asset('lte/src/assets/img/AdminLTELogo.png') }}" alt="" class="mb-2" style="max-width: 150px">
                    </div>
                    <h3 class="text-center mt-3" style="margin-bottom: -8px">{{ __('Register') }}</h3>
                    <div class="card-body mx_auto">
                        <form action="{{ route('register') }}" method="POST">
                            @csrf

                            <div class="row mb-3 mx-auto" style="max-width: 420px">
                                <div class="col-md-12">
                                    <label class="form-label" for="name">{{ __('Name') }}</label>
                                </div>
                                <div class="col-md-12">
                                    <input autocomplete="name" autofocus
                                        class="form-control @error('name') is-invalid @enderror" id="name"
                                        name="name" type="name" value="{{ old('name') }}">

                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3 mx-auto" style="max-width: 420px">
                                <div class="col-md-12">
                                    <label class="form-label" for="email">{{ __('Email') }}</label>
                                </div>
                                <div class="col-md-12">
                                    <input autocomplete="email" autofocus
                                        class="form-control @error('email') is-invalid @enderror" id="email"
                                        name="email" type="email" value="{{ old('email') }}">

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3 mx-auto" style="max-width: 420px">
                                <div class="col-md-12">
                                    <label class="form-label" for="password">{{ __('Password') }}</label>
                                </div>
                                <div class="col-md-12">
                                    <input autocomplete="new-password" autofocus
                                        class="form-control @error('password') is-invalid @enderror" id="password"
                                        name="password" type="password" value="{{ old('password') }}">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3 mx-auto" style="max-width: 420px">
                                <div class="col-md-12">
                                    <label class="col-md-4 col-form-label text-md-end"
                                    for="password-confirm">{{ __('Confirm Password') }}</label>
                                </div>

                                <div class="col-md-12">
                                    <input autocomplete="new-password" class="form-control" id="password-confirm"
                                        name="password_confirmation" required type="password">
                                </div>
                            </div>

                            <div class="row mb-3 mx-auto" style="max-width: 400px">
                                    <button class="btn btn-warning mb-1" type="submit">
                                        {{ __('Register') }}
                                    </button>
                                    @if (Route::has('login'))
                                        <a class="btn btn-secondary mb-1 mt-1"
                                            href="{{ route('login') }}">{{ __('Login') }}</a>
                                    @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
