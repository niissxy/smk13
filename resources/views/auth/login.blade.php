@extends('layouts.app')

@section('title', 'Login')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card mx-auto" style="width: 30rem; border-radius: 15px">
                    <div class="card-title mt-5 mb-3 mx-auto ">
                        <h2>{{ __('LoginXXXX') }}</h2>
                    </div>
                    <div class="card-body mx_auto">

                        <!-- <form action="{{ url('login') }}" id="formLogin" method="POST"> -->
                            @csrf
                            <div class="row mb-3 mx-auto" style="max-width: 420px">
                                <div class="col-md-12">
                                    <label class="form-label " for="name">{{ __('Name') }}</label>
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
                                    <label class="form-label" for="password">{{ __('Password') }}</label>
                                </div>
                                <div class="col-md-12">
                                    <input autocomplete="password" autofocus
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
                                <button class="btn btn-warning mb-1" onclick="login();"></button>
                                @if (Route::has('register'))
                                    <a class="btn btn-secondary mb-1 mt-1"
                                        href="{{ route('register') }}">{{ __('Register') }}</a>
                                @endif
                            </div>
                            <div class="alert alert-danger" id="error" role="alert" style="display: none">
                                <p>

                                    Username atau password salah
                                </p>
                            </div>
                        <!-- </form> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    
@endsection
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script>
        function login()
            {
                var username = $('#name').val();
                var password = $('#password').val();
                console.log(username);
                console.log(password);

                $.ajax({
                    url : "{{url('login')}}",
                        type: "POST",
                        data:{"_token":"{{ csrf_token() }}", name:username, password:password},
                        dataType:'json',
                            success: function(data){
                                alert(data.message);
                            },error(){
                                alert(data.message);
                            }
                        });

            }

    </script>
