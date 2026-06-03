<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Sign in · Division Users</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="login-page">
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-brand">
                <span class="login-logo">SKS</span>
            </div>
            <h1 class="login-title">Sign in</h1>
            <p class="login-subtitle">Division Users Management</p>

            <form action="{{ route('login') }}" method="POST" class="login-form">
                @csrf

                <div class="login-field">
                    <label for="email" class="login-label">Email</label>
                    <input type="email" name="email" id="email"
                        class="login-input @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" required autofocus autocomplete="email"
                        placeholder="you@example.com">
                    @error('email')
                        <span class="login-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="login-field">
                    <label for="password" class="login-label">Password</label>
                    <input type="password" name="password" id="password"
                        class="login-input @error('password') is-invalid @enderror"
                        required autocomplete="current-password" placeholder="••••••••">
                    @error('password')
                        <span class="login-error">{{ $message }}</span>
                    @enderror
                </div>

                <label class="login-remember">
                    <input type="checkbox" name="remember" id="remember" @checked(old('remember'))>
                    <span>Remember me</span>
                </label>

                <button type="submit" class="login-btn">Sign in</button>
            </form>
        </div>
        <p class="login-footer">&copy; {{ date('Y') }} Division Users</p>
    </div>
</body>
</html>
