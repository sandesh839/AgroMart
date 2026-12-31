@extends('front.layouts.app')

@section('content')
    <!-- Breadcrumb -->
    <section class="section-5 pt-3 pb-3 bg-white border-bottom">
        <div class="container">
            <ol class="breadcrumb mb-0 p-0 bg-transparent">
                <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('front.home') }}">Home</a></li>
                <li class="breadcrumb-item active text-dark font-weight-bold" aria-current="page">Login</li>
            </ol>
        </div>
    </section>

    <!-- Custom Styling -->
    <style>
        .login-section {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 15px;
            background-color: #f4f6f9;
        }

        .login-split-card {
            width: 100%;
            max-width: 900px;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            display: flex;
            flex-wrap: wrap;
        }

        /* Left Side Banner */
        .login-banner {
            flex: 1;
            min-width: 300px;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .login-banner::after {
            content: '';
            position: absolute;
            bottom: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 50%;
            pointer-events: none;
        }

        .brand-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            width: fit-content;
        }

        .banner-content h2 {
            font-size: 28px;
            font-weight: 700;
            line-height: 1.3;
            margin-top: 20px;
        }

        .banner-content p {
            color: #94a3b8;
            font-size: 14px;
            margin-top: 10px;
        }

        /* Right Side Form */
        .login-form-wrapper {
            flex: 1.1;
            min-width: 320px;
            padding: 48px 40px;
            background: #ffffff;
        }

        .form-header h3 {
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .form-header p {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 28px;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group-custom label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
            display: block;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper .form-control {
            height: 48px;
            padding-left: 42px;
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .input-wrapper .form-control:focus {
            border-color: #0f172a;
            box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.1);
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
            pointer-events: none;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            cursor: pointer;
            border: none;
            background: none;
            padding: 0;
            font-size: 14px;
        }

        .btn-brand {
            height: 48px;
            background: #0f172a;
            color: #ffffff;
            font-weight: 600;
            border-radius: 10px;
            border: none;
            width: 100%;
            margin-top: 8px;
            transition: all 0.2s ease;
        }

        .btn-brand:hover {
            background: #1e293b;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.2);
        }

        .custom-alert-box {
            max-width: 900px;
            width: 100%;
            margin-bottom: 20px;
            border-radius: 10px;
        }
    </style>

    <!-- Main Section -->
    <section class="login-section">
        <div class="container d-flex flex-column align-items-center">

            <!-- Flash Alerts -->
            @if(Session::has('success'))
                <div class="alert alert-success custom-alert-box alert-dismissible fade show" role="alert" id="successAlert">
                    {{ Session::get('success') }}
                </div>
                <script>setTimeout(() => { document.getElementById('successAlert')?.remove(); }, 3500);</script>
            @endif

            @if(Session::has('error'))
                <div class="alert alert-danger custom-alert-box alert-dismissible fade show" role="alert" id="errorAlert">
                    {{ Session::get('error') }}
                </div>
                <script>setTimeout(() => { document.getElementById('errorAlert')?.remove(); }, 3500);</script>
            @endif

            <!-- Split Card Container -->
            <div class="login-split-card">
                
                <!-- Left Banner Side -->
                <div class="login-banner">
                    <div>
                        <span class="brand-badge">Welcome</span>
                        <div class="banner-content">
                            <h2>Manage your account seamlessly.</h2>
                            <p>Access your dashboard, track orders, and update your profile all in one place.</p>
                        </div>
                    </div>
                    <div class="small text-muted text-white-50">
                        &copy; {{ date('Y') }} Your Brand
                    </div>
                </div>

                <!-- Right Form Side -->
                <div class="login-form-wrapper">
                    <div class="form-header">
                        <h3>Account Login</h3>
                        <p>Enter your credentials to continue</p>
                    </div>

                    <form action="{{ route('account.authenticate') }}" method="post">
                        @csrf

                        <!-- Email Field -->
                        <div class="input-group-custom">
                            <label for="email">Email</label>
                            <div class="input-wrapper">
                                <span class="input-icon">✉</span>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    class="form-control @error('email') is-invalid @enderror" 
                                    placeholder="Enter your email address"
                                    value="{{ old('email') }}"
                                    required 
                                    autofocus
                                >
                            </div>
                            @error('email')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div class="input-group-custom">
                            <div class="d-flex justify-content-between align-items-center">
                                <label for="password">Password</label>
                                <a href="{{ route('account.forgetPassword') }}" class="small text-decoration-none text-muted fw-semibold">Forgot?</a>
                            </div>
                            <div class="input-wrapper">
                                <span class="input-icon">🔒</span>
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    class="form-control @error('password') is-invalid @enderror" 
                                    {{-- placeholder="••••••••"  --}}
                                    required
                                >
                                <button type="button" class="toggle-password" onclick="togglePasswordVisibility()">Show</button>
                            </div>
                            @error('password')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-brand">Sign In</button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top small text-muted">
                        Don't have an account? 
                        <a href="{{ route('account.register') }}" class="text-dark font-weight-bold text-decoration-none">Sign up</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Password Toggle Script -->
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.querySelector('.toggle-password');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleBtn.textContent = 'Hide';
            } else {
                passwordInput.type = 'password';
                toggleBtn.textContent = 'Show';
            }
        }
    </script>
@endsection