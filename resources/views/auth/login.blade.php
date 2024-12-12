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
                    <h3 class="text-center mt-3" style="margin-bottom: -8px">{{ __('Login') }}</h3>
                    <div class="card-body mx_auto">

                        @csrf
                        <div class="row mb-3 mx-auto" style="max-width: 420px">
                            <div class="col-md-12">
                                <label class="form-label" for="name">{{ __('Name') }}</label>
                            </div>
                            <div class="col-md-12">
                                <input autocomplete="name" autofocus class="form-control" id="name" name="name"
                                    type="name" value="{{ old('name') }}">

                                <div class="invalid-feedback" id="name"></div>
                            </div>
                        </div>

                        <div class="row mb-3 mx-auto" style="max-width: 420px">
                            <div class="col-md-12">
                                <label class="form-label" for="password">{{ __('Password') }}</label>
                            </div>
                            <div class="col-md-12">
                                <input autocomplete="password" autofocus class="form-control" id="password" name="password"
                                    type="password" value="{{ old('password') }}">

                                <div class="invalid-feedback" id="password"></div>
                            </div>
                        </div>

                        {{-- <div class="row mb-3 mx-auto" style="max-width: 420px">
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input {{ old('remember') ? 'checked' : '' }} class="form-check-input" id="remember"
                                        name="remember" type="checkbox">

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div> --}}

                        <div class="row mb-3 mx-auto" style="max-width: 420px">
                            <div class="col-md-12 ">
                                <a href="{{ route('password.request') }}">{{ __('Reset Password') }}</a>
                            </div>
                        </div>

                        <div class="row mb-3 mx-auto" style="max-width: 400px">
                            <button class="btn btn-warning mb-1 btn-login">{{ __('Login') }}</button>
                            @if (Route::has('register'))
                                <a class="btn btn-secondary mb-1 mt-1"
                                    href="{{ url('register') }}">{{ __('Register') }}</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
    crossorigin="anonymous"></script>
<script>
    $(document).ready(function() {

        $(".btn-login").click(function() {

            var name = $("#name").val();
            var password = $("#password").val();
            var token = $("meta[name='csrf-token']").attr("content");

            if (name.length == "") {

                Swal.fire({
                    type: 'warning',
                    title: 'Oops...',
                    text: 'Name Wajib Diisi!'
                });

            } else if (password.length == "") {

                Swal.fire({
                    type: 'warning',
                    title: 'Oops...',
                    text: 'Password Wajib Diisi!'
                });

            } else {

                $.ajax({

                    url: "{{ url('login') }}",
                    type: "POST",
                    dataType: "JSON",
                    cache: false,
                    data: {
                        "name": name,
                        "password": password,
                        "_token": token
                    },

                    success: function(response) {

                        if (response.success) {

                            Swal.fire({
                                    type: 'success',
                                    title: 'Login Berhasil!',
                                    text: 'Anda akan diarahkan dalam 3 Detik',
                                    icon: 'success',
                                    timer: 3000,
                                    showCancelButton: false,
                                    showConfirmButton: false
                                })
                                .then(function() {
                                    window.location.href =
                                        "{{ route('home') }}";
                                });

                        }
                    },

                    error: function(response) {

                        Swal.fire({
                                type: 'error',
                                title: 'Login Gagal!',
                                text: 'Username / Password Salah'
                            });

                        console.log(response);

                    }

                });

            }

        });

    });
</script>

