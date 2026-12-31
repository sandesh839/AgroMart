@extends('front.layouts.app')

@section('content')
    <section class="section-5 pt-3 pb-3 mb-3 bg-white border-bottom">
        <div class="container">
            <div class="light-font">
                <ol class="breadcrumb primary-color mb-0" style="background: transparent; padding: 0;">
                    <li class="breadcrumb-item"><a class="text-dark" href="{{ route('front.home') }}">Home</a></li>
                    <li class="breadcrumb-item active text-muted">Reset Password</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="section-10 py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-lg-5 mx-auto">

                    @if(Session::has('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ Session::get('error') }}
                        </div>
                    @endif

                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4 p-sm-5">
                            <h3 class="card-title text-center mb-3 font-weight-bold">Update Password</h3>
                            <p class="text-muted text-center small mb-4">
                                Please choose a strong, secure new password for your account.
                            </p>

                            <form action="{{ route('account.processResetPassword') }}" method="post">
                                @csrf

                                <input type="hidden" name="token" value="{{ $token }}">

                                <div class="form-group mb-3">
                                    <label for="new_password" class="form-label text-muted small font-weight-bold">New Password</label>
                                    <input
                                        type="password"
                                        id="new_password"
                                        class="form-control py-2 {{ $errors->has('new_password') ? 'is-invalid' : '' }}"
                                        placeholder="Min 8 characters"
                                        name="new_password"
                                    >
                                    @if ($errors->has('new_password'))
                                        <p class="text-danger small mb-0 mt-1 d-block">{{ $errors->first('new_password') }}</p>
                                    @endif
                                </div>

                                <div class="form-group mb-4">
                                    <label for="confirm_password" class="form-label text-muted small font-weight-bold">Confirm New Password</label>
                                    <input
                                        type="password"
                                        id="confirm_password"
                                        class="form-control py-2 {{ $errors->has('confirm_password') ? 'is-invalid' : '' }}"
                                        placeholder="Repeat your password"
                                        name="confirm_password"
                                    >
                                    @if ($errors->has('confirm_password'))
                                        <p class="text-danger small mb-0 mt-1 d-block">{{ $errors->first('confirm_password') }}</p>
                                    @endif
                                </div>

                                <div class="form-group mb-3">
                                    <button type="submit" class="btn btn-dark btn-block py-2 font-weight-bold shadow-sm">
                                        Update Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection
