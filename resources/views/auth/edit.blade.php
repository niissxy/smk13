@extends('layouts.app')

@section('title', 'Reset Password')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card mx-auto" style="width: 30rem; border-radius: 15px">
                    <div class="card-title mt-5 mb-3 mx-auto ">
                        <h2>{{ __('Reset Password') }}</h2>
                    </div>
                    @if (session('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card-body mx_auto">

                        <form action="{{  route('password.edit') }}" id="formReset" method="POST">
                            @method('put')
                            @csrf

                            <div class="row mb-3 mx-auto" style="max-width: 420px">
                                <div class="col-md-12">
                                    <label class="form-label" for="currentPassword">{{ __('Current Password') }}</label>
                                </div>
                                <div class="col-md-12">
                                    <input autocomplete="new-currentPassword" autofocus
                                        class="form-control @error('currentPassword') is-invalid @enderror" id="currentPassword"
                                        name="currentPassword" type="password" value="{{ old('currentPassword') }}">

                                    @error('currentPassword')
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
                                        name="password_confirmation" type="password">
                                </div>
                            </div>

                            <div class="row mb-3 mx-auto" style="max-width: 400px">
                                <button class="btn btn-warning mb-1" type="submit">{{ __('Update Password') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
