@extends('front.layouts.app')

@section('content')
    <section class="section-5 pt-3 pb-3 mb-3 bg-white border-bottom">
        <div class="container">
            <div class="light-font">
                <ol class="breadcrumb primary-color mb-0" style="background: transparent; padding: 0;">
                    <li class="breadcrumb-item"><a class="text-dark" href="{{ route('front.home') }}">Home</a></li>
                    <li class="breadcrumb-item active text-muted">Forgot Password</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="section-10 py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-lg-5 mx-auto">

                    @if (Session::has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert" id="successAlert">
                            {{ Session::get('success') }}
                        </div>
                        <script>
                            setTimeout(function() {
                                var alertEl = document.getElementById('successAlert');
                                if (alertEl) alertEl.style.display = 'none';
                            }, 4000);
                        </script>
                    @endif

                    @if (Session::has('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" id="errorAlert">
                            {{ Session::get('error') }}
                        </div>
                        <script>
                            setTimeout(function() {
                                var alertEl = document.getElementById('errorAlert');
                                if (alertEl) alertEl.style.display = 'none';
                            }, 4000);
                        </script>
                    @endif

                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4 p-sm-5">
                            <h3 class="card-title text-center mb-3 font-weight-bold">Forgot Password</h3>
                            <p class="text-muted text-center small mb-4">
                                Enter your registered email address below and we'll send you a secure link to reset your
                                account credentials.
                            </p>

                            <form action="{{ route('account.processForgetPassword') }}" method="post">
                                @csrf

                                <div class="form-group mb-4">
                                    <label for="email" class="form-label text-muted small font-weight-bold">Email
                                        Address</label>

                                    <input type="email" id="email"
                                        class="form-control py-2 {{ $errors->has('email') ? 'is-invalid' : '' }}"
                                        placeholder="name@example.com" name="email" value="{{ old('email') }}">

                                    @if ($errors->has('email'))
                                        <p class="text-danger small mb-0 mt-1 d-block">
                                            {{ $errors->first('email') }}
                                        </p>
                                    @endif
                                </div>

                                <div class="form-group mb-3">
                                    <button type="submit" class="btn btn-dark btn-block py-2 font-weight-bold shadow-sm">
                                        Send Reset Link
                                    </button>
                                </div>

                                <div class="text-center mt-4">
                                    <a href="{{ route('account.login') }}"
                                        class="text-decoration-none small text-secondary font-weight-bold">
                                        <i class="fas fa-arrow-left mr-1 small"></i> Back to Login
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection
