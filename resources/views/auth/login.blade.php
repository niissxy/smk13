@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card mx-auto" style="max-width: 500px">
                    <div class="card-header mx-auto"><h2>Login</h2></div>

                    <div class="card-body">
                        <form action="{{ route('login') }}" method="POST">
                            @csrf

                            <div class="row mb-3">
                                <label class="col-md-4 col-form-label text-md-end"
                                    for="name">{{ __('Name') }}</label>

                                <div class="col-md-6">
                                    <input autocomplete="name" autofocus
                                        class="form-control @error('name') is-invalid @enderror" id="name"
                                        name="name" required type="name" value="{{ old('name') }}">

                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-md-4 col-form-label text-md-end"
                                    for="password">{{ __('Password') }}</label>

                                <div class="col-md-6">
                                    <input autocomplete="current-password"
                                        class="form-control @error('password') is-invalid @enderror" id="password"
                                        name="password" required type="password">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6 offset-md-4">
                                    <div class="form-check">
                                        <input {{ old('remember') ? 'checked' : '' }} class="form-check-input"
                                            id="remember" name="remember" type="checkbox">

                                        <label class="form-check-label" for="remember">
                                            {{ __('Remember Me') }}
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-0 ">
                                <div class="col-md-8 offset-md-4 mb-3">
                                    <button class="btn btn-primary" type="submit">
                                        {{ __('Login') }}
                                    </button>
                                    @guest
                                        @if (Route::has('register'))
                                            <a class="btn btn-primary mx-2"
                                                href="{{ route('register') }}">{{ __('Register') }}</a>
                                        @endif
                                    @else
                                        <li class="nav-item dropdown">
                                            <a aria-expanded="false" aria-haspopup="true" class="nav-link dropdown-toggle"
                                                data-bs-toggle="dropdown" href="#" id="navbarDropdown" role="button"
                                                v-pre>
                                                {{ Auth::user()->name }}
                                            </a>

                                            <div aria-labelledby="navbarDropdown" class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item" href="{{ route('logout') }}"
                                                    onclick="event.preventDefault();
                                                        document.getElementById('logout-form').submit();">
                                                    {{ __('Logout') }}
                                                </a>

                                                <form action="{{ route('logout') }}" class="d-none" id="logout-form"
                                                    method="POST">
                                                    @csrf
                                                </form>
                                            </div>
                                        </li>
                                    @endguest


                                </div>
                                <div class="col-md-8">
                                    @if (Route::has('password.request'))
                                        <a class="btn btn-link justify-content-end" href="{{ route('password.request') }}">
                                            {{ __('Forgot Your Password?') }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
