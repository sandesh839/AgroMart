{{-- <!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Laravel Shop :: Administrative Panel</title>
		<!-- Google Font: Source Sans Pro -->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
		<!-- Font Awesome -->
		<link rel="stylesheet" href="{{ asset('admin-asset/plugins/fontawesome-free/css/all.min.css') }}">
		<!-- Theme style -->
		<link rel="stylesheet" href="/admin-asset/css/adminlte.min.css">
		<link rel="stylesheet" href="/admin-asset/css/custom.css">
	</head>
	<body class="hold-transition login-page">
		<div class="login-box">
			<!-- /.login-logo -->

@include('admin.message')
			<div class="card card-outline card-primary">
			  	<div class="card-header text-center">
					<a href="#" class="h3">Admin Login</a>
			  	</div>
			  	<div class="card-body">
					<p class="login-box-msg">Sign in to start your session</p>


						<form action="{{ route('admin.authenticate') }}" method="post">
							@csrf
				  		<div class="input-group mb-3">
								<input type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" name="email" value="{{ old('email') }}">
							<div class="input-group-append">
					  			<div class="input-group-text">
									<span class="fas fa-envelope"></span>
					  			</div>
							</div>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>

                            @enderror
				  		</div>
				  		<div class="input-group mb-3">
								<input type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" name="password">
							<div class="input-group-append">
					  			<div class="input-group-text">
									<span class="fas fa-lock"></span>
					  			</div>
							</div>
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>

                            @enderror
				  		</div>
				  		<div class="row">
							<!-- <div class="col-8">
					  			<div class="icheck-primary">
									<input type="checkbox" id="remember">
									<label for="remember">
						  				Remember Me
									</label>
					  			</div>
							</div> -->
							<!-- /.col -->
							<div class="col-4">
					  			<button type="submit" class="btn btn-primary btn-block">Login</button>
							</div>
							<!-- /.col -->
				  		</div>
					</form>
		  			<p class="mb-1 mt-3">
				  		<a href="{{ route('account.forgetPassword') }}">I forgot my password</a>
					</p>
			  	</div>
			  	<!-- /.card-body -->
			</div>
			<!-- /.card -->
		</div>
		<!-- ./wrapper -->
		<!-- jQuery -->
		<script src="/admin-asset/plugins/jquery/jquery.min.js"></script>
		<!-- Bootstrap 4 -->
		<script src="/admin-asset/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
		<!-- AdminLTE App -->
		<script src="/admin-asset/js/adminlte.min.js"></script>
		<!-- AdminLTE for demo purposes -->
		<script src="/admin-asset/js/demo.js"></script>
	</body>
</html>


 --}}



 @extends('front.layouts.app')

@section('content')
    <section class="section-5 pt-3 pb-3 mb-3 bg-white shadow-sm">
        <div class="container">
            <div class="light-font">
                <ol class="breadcrumb primary-color mb-0 bg-transparent p-0">
                    <li class="breadcrumb-item"><a class="text-dark" href="{{ route('front.home') }}">Home</a></li>
                    <li class="breadcrumb-item active text-primary">Admin Login</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="section-10 pb-5">
        <div class="container">
            {{-- Success Alert --}}
            @if(Session::has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" id="successAlert">
                    {{ Session::get('success') }}
                </div>
                <script>
                    setTimeout(function() {
                        let alert = document.getElementById('successAlert');
                        if (alert) { alert.style.display = 'none'; }
                    }, 3000);
                </script>
            @endif

            {{-- Error Alert --}}
            @if(Session::has('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert" id="errorAlert">
                    {{ Session::get('error') }}
                </div>
                <script>
                    setTimeout(function() {
                        let alert = document.getElementById('errorAlert');
                        if (alert) { alert.style.display = 'none'; }
                    }, 3000);
                </script>
            @endif

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="login-form card shadow-sm border-0 p-4 rounded bg-white">
                        <form action="{{ route('admin.authenticate') }}" method="post">
                            @csrf
                            <h4 class="modal-title mb-4 text-center font-weight-bold text-dark">Admin Panel Login</h4>
                            
                            <div class="form-group mb-3">
                                <label for="email" class="mb-2 text-muted">Email Address</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter admin email" name="email" value="{{ old('email') }}">
                                @error('email')
                                    <p class="text-danger small mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="password" class="mb-2 text-muted">Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter password" name="password">
                                @error('password')
                                    <p class="text-danger small mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group small mb-4 d-flex justify-content-between align-items-center">
                                <a href="{{ route('account.forgetPassword') }}" class="forgot-link text-primary">Forgot Password?</a>
                            </div>

                            <button type="submit" class="btn btn-dark btn-block btn-lg w-100 py-2">Sign In</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
