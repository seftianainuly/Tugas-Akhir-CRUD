<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Manajemen Data Dokter</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="login-page">
        <section class="login-card" aria-labelledby="login-title">
            <div class="login-brand">
                <div class="brand-mark" aria-hidden="true">+</div>
                <h1 id="login-title">Manajemen Data Dokter</h1>
                <p>Silakan masuk untuk melanjutkan</p>
            </div>

            @if (session('status'))
                <div class="alert" role="status">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control" id="email" name="email" type="email"
                        value="{{ old('email') }}" autocomplete="username" required autofocus>
                    @error('email')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Kata sandi</label>
                    <input class="form-control" id="password" name="password" type="password"
                        autocomplete="current-password" required>
                    @error('password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <label class="remember-row">
                    <input type="checkbox" name="remember" value="1">
                    Ingat saya
                </label>

                <button class="button button-primary login-submit" type="submit">Masuk</button>
            </form>

            <p class="demo-account">
                Akun demo lokal:<br>
                <strong>admin@example.com</strong> / <strong>password</strong>
            </p>
        </section>
    </main>
</body>
</html>
