@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card mx-auto" style="width: 30rem; border-radius: 15px">
                <div class="card-title mt-5 mx-auto">
                    <img src="{{ asset('lte/src/assets/img/AdminLTELogo.png') }}" alt="" class="mb-2" style="max-width: 150px">
                    
                </div>
                <h3 class="text-center mt-3 mb-3" style="margin-bottom: -8px">{{ __('Reset Password') }}</h3>

                <div class="card-body">
                    <div class="row mx-auto" style="max-width: 395px">

                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="row mb-3 mx-auto" style="max-width: 420px">
                            <div class="col-md-12">
                                <label class="form-label" for="email">{{ __('Email Address') }}</label>
                            </div>
                            <div class="col-md-12">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3 mx-auto" style="max-width: 400px">
                            <button class="btn btn-warning mb-1" type="submit">{{ __('Send Password Reset Link') }}</button>
                            <a class="btn btn-secondary mb-1 mt-1" href="{{ url('login') }}">{{ __('Back') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
