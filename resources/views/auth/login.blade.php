@extends('layouts.app')

@section('title', 'Login')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card mx-auto" style="width: 30rem; border-radius: 15px">
                    <div class="card-title mt-5 mb-3 mx-auto ">
                        <h2>{{ __('Login') }}</h2>
                    </div>
                    <div class="card-body mx_auto">
                        
                        <form action="{{ url('login') }}" id="formLogin" method="POST">
                            @csrf
                            <div class="row mb-3 mx-auto" style="max-width: 420px">
                                <div class="col-md-12">
                                    <label class="form-label " for="name">{{ __('Name') }}</label>
                                </div>
                                <div class="col-md-12">
                                    <input autocomplete="name" autofocus class="form-control" id="name" name="name"
                                        type="name" value="{{ old('name') }}">

                                    <div class="invalid-feedback" id="errorName"></div>
                                </div>
                            </div>

                            <div class="row mb-3 mx-auto" style="max-width: 420px">
                                <div class="col-md-12">
                                    <label class="form-label" for="password">{{ __('Password') }}</label>
                                </div>
                                <div class="col-md-12">
                                    <input autocomplete="password" autofocus class="form-control" id="password"
                                        name="password" type="password" value="{{ old('password') }}">

                                    <div class="invalid-feedback" id="errorPassword"></div>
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
                                <button class="btn btn-warning mb-1" type="submit">{{ __('Login') }}</button>
                                @if (Route::has('register'))
                                    <a class="btn btn-secondary mb-1 mt-1"
                                        href="{{ route('register') }}">{{ __('Register') }}</a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById('formLogin');
        const nameInput = document.getElementById('name');
        const passwordInput = document.getElementById('password');
        const errorName = document.getElementById('errorName');
        const errorPassword = document.getElementById('errorPassword');

        form.addEventListener('submit', function(event) {
            let valid = true;

            errorName.textContent = '';
            errorPassword.textContent = '';

            if (nameInput.value.trim() === '') {
                errorName.textContent = 'Name is required.';
                nameInput.classList.add('is-invalid');
                valid = false;
            } else {
                nameInput.classList.remove('is-invalid');
            }

            if (passwordInput.value.trim() === '') {
                errorPassword.textContent = 'Password is required.';
                passwordInput.classList.add('is-invalid');
                valid = false;
            } else {
                passwordInput.classList.remove('is-invalid');
            }

            if (!valid) {
                event.preventDefault();
            }
        });
    });
</script>
