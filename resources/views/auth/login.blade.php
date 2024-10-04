@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card mx-auto" style="width: 30rem; border-radius: 15px">
                        <div class="card-title mt-5 mb-3 mx-auto">
                            <h2>Login</h2>
                        </div>

                    <div class="card-body mx_auto">
                        <form action="{{ route('login') }}" method="POST">
                            @csrf

                            <div class="row mb-3 mx-auto" style="max-width: 420px">
                                <div class="col-md-12">
                                    <label class="form-label" for="name">{{ __('Name') }}</label>
                                </div>
                                <div class="col-md-12">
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

                            <div class="row mb-3 mx-auto" style="max-width: 420px">
                                <div class="col-md-12">
                                    <label class="form-label" for="password">{{ __('Password') }}</label>
                                </div>
                                <div class="col-md-12">
                                    <input autocomplete="password" autofocus
                                        class="form-control @error('password') is-invalid @enderror" id="password"
                                        password="password" required type="password" value="{{ old('password') }}">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3 mx-auto" style="max-width: 420px">
                                <div class="col-md-12">
                                    <div class="form-check">
                                        <input {{ old('remember') ? 'checked' : '' }} class="form-check-input"
                                            id="remember" name="remember" type="checkbox">

                                        <label class="form-check-label" for="remember">
                                            {{ __('Remember Me') }}
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3 mx-auto" style="max-width: 400px">
                                    <a href="{{ __('Login') }}" type="submit" class="btn btn-primary mb-1 mt-1">Login</a>
                                @guest
                                    @if (Route::has('register'))
                                        <a class="btn btn-secondary mb-1 mt-1"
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
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
