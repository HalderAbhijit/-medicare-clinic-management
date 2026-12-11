<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | MediCare</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="admin-login-body">

    <div class="admin-login-wrapper">

        <div class="admin-login-card">

            <div class="admin-login-logo">
                <i class="bi bi-hospital"></i>
            </div>

            <h1>MediCare</h1>
            <p class="admin-login-subtitle">Clinic Administration Portal</p>

            <div class="admin-login-divider"></div>

            <h3>Administrator Login</h3>
            <p class="text-muted">Sign in to manage your clinic.</p>

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email Address</label>

                    <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                        placeholder="Enter administrator email" autocomplete="username" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>

                    <input type="password" name="password" class="form-control" placeholder="Enter password"
                        autocomplete="current-password" required>
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox" class="form-check-input" name="remember" value="1" id="remember">

                    <label class="form-check-label" for="remember">
                        Remember me
                    </label>
                </div>

                <button type="submit" class="btn btn-primary-custom w-100">
                    Sign In
                    <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="admin-login-footer">
                <a href="{{ route('home') }}">
                    <i class="bi bi-arrow-left"></i>
                    Back to Website
                </a>
            </div>

        </div>

    </div>

</body>

</html>