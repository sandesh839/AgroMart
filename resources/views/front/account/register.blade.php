@extends('front.layouts.app')

@section('content')
    <!-- Breadcrumb -->
    <section class="section-5 pt-3 pb-3 bg-white border-bottom">
        <div class="container">
            <ol class="breadcrumb mb-0 p-0 bg-transparent">
                <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('front.home') }}">Home</a></li>
                <li class="breadcrumb-item active text-dark font-weight-bold" aria-current="page">Register</li>
            </ol>
        </div>
    </section>

    <!-- Custom Styling -->
    <style>
        .register-section {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 15px;
            background-color: #f4f6f9;
        }

        .register-split-card {
            width: 100%;
            max-width: 950px;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            display: flex;
            flex-wrap: wrap;
        }

        /* Left Side Banner */
        .register-banner {
            flex: 1;
            min-width: 320px;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .register-banner::after {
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
        .register-form-wrapper {
            flex: 1.2;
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
            margin-bottom: 24px;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 16px;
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
            height: 46px;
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
            font-size: 15px;
            pointer-events: none;
        }

        .invalid-feedback {
            font-size: 12.5px;
            margin-top: 4px;
            color: #ef4444;
            font-weight: 500;
            display: block;
        }

        .btn-brand {
            height: 48px;
            background: #0f172a;
            color: #ffffff;
            font-weight: 600;
            border-radius: 10px;
            border: none;
            width: 100%;
            margin-top: 12px;
            transition: all 0.2s ease;
        }

        .btn-brand:hover {
            background: #1e293b;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.2);
        }
    </style>

    <!-- Main Section -->
    <section class="register-section">
        <div class="container d-flex flex-column align-items-center">

            <!-- Split Card Container -->
            <div class="register-split-card">
                
                <!-- Left Banner Side -->
                <div class="register-banner">
                    <div>
                        <span class="brand-badge">Join Us</span>
                        <div class="banner-content">
                            <h2>Start your journey with us today.</h2>
                            <p>Create an account to unlock exclusive features, manage orders, and get personalized recommendations.</p>
                        </div>
                    </div>
                    <div class="small text-white-50">
                        &copy; {{ date('Y') }} Your Brand
                    </div>
                </div>

                <!-- Right Form Side -->
                <div class="register-form-wrapper">
                    <div class="form-header">
                        <h3>Create Your Account</h3>
                        <p>Fill in the information below to get started</p>
                    </div>

                    <form action="{{ route('account.register') }}" method="post" name="registrationForm" id="registrationForm">
                        @csrf

                        <!-- Name Field -->
                        <div class="input-group-custom">
                            <label for="name">Full Name</label>
                            <div class="input-wrapper">
                                <span class="input-icon">👤</span>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    class="form-control" 
                                    placeholder="Enter your full name"
                                >
                            </div>
                            <p class="mb-0"></p>
                        </div>

                        <!-- Email Field -->
                        <div class="input-group-custom">
                            <label for="email">Email Address</label>
                            <div class="input-wrapper">
                                <span class="input-icon">✉</span>
                                <input 
                                    type="text" 
                                    id="email" 
                                    name="email" 
                                    class="form-control" 
                                    placeholder="Enter your email address"
                                >
                            </div>
                            <p class="mb-0"></p>
                        </div>

                        <!-- Phone Field -->
                        <div class="input-group-custom">
                            <label for="phone">Phone Number</label>
                            <div class="input-wrapper">
                                <span class="input-icon">📞</span>
                                <input 
                                    type="text" 
                                    id="phone" 
                                    name="phone" 
                                    class="form-control" 
                                    placeholder="Enter phone number"
                                >
                            </div>
                            <p class="mb-0"></p>
                        </div>

                        <!-- Password Field -->
                        <div class="input-group-custom">
                            <label for="password">Password</label>
                            <div class="input-wrapper">
                                <span class="input-icon">🔒</span>
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    class="form-control" 
                                    placeholder="••••••••"
                                >
                            </div>
                            <p class="mb-0"></p>
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="input-group-custom">
                            <label for="password_confirmation">Confirm Password</label>
                            <div class="input-wrapper">
                                <span class="input-icon">🔒</span>
                                <input 
                                    type="password" 
                                    id="password_confirmation" 
                                    name="password_confirmation" 
                                    class="form-control" 
                                    placeholder="••••••••"
                                >
                            </div>
                            <p class="mb-0"></p>
                        </div>

                        <button type="submit" class="btn btn-brand">Register Now</button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top small text-muted">
                        Already have an account? 
                        <a href="{{ route('account.login') }}" class="text-dark font-weight-bold text-decoration-none">Login Now</a>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection

@section('customJs')
<script type="text/javascript">
$('#registrationForm').submit(function(e) {
    e.preventDefault();

    $("button[type='submit']").prop('disabled', true);

    $.ajax({
        url: "{{ route('account.processRegister') }}",
        type: "POST",
        dataType: "json",
        data: $(this).serializeArray(),
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            $("button[type='submit']").prop('disabled', false);

            if (response.status && response.status === 'false') {
                var errors = response.errors || {};

                // Name validation
                if (errors.name) {
                    $('#name').siblings('p').addClass('invalid-feedback').html(errors.name[0] || errors.name);
                    $('#name').addClass('is-invalid');
                } else {
                    $('#name').siblings('p').removeClass('invalid-feedback').html('');
                    $('#name').removeClass('is-invalid');
                }

                // Email validation
                if (errors.email) {
                    $('#email').siblings('p').addClass('invalid-feedback').html(errors.email[0] || errors.email);
                    $('#email').addClass('is-invalid');
                } else {
                    $('#email').siblings('p').removeClass('invalid-feedback').html('');
                    $('#email').removeClass('is-invalid');
                }

                // Phone validation
                if (errors.phone) {
                    $('#phone').siblings('p').addClass('invalid-feedback').html(errors.phone[0] || errors.phone);
                    $('#phone').addClass('is-invalid');
                } else {
                    $('#phone').siblings('p').removeClass('invalid-feedback').html('');
                    $('#phone').removeClass('is-invalid');
                }

                // Password validation
                if (errors.password) {
                    $('#password').siblings('p').addClass('invalid-feedback').html(errors.password[0] || errors.password);
                    $('#password').addClass('is-invalid');
                } else {
                    $('#password').siblings('p').removeClass('invalid-feedback').html('');
                    $('#password').removeClass('is-invalid');
                }
            } else {
                $('#name, #email, #phone, #password').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                window.location.href = "{{ route('account.login') }}";
            }
        },
        error: function(xhr) {
            $("button[type='submit']").prop('disabled', false);
            alert('Registration failed. Please try again.');
        }
    });
});
</script>
@endsection