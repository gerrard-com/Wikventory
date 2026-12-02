<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b0e09">
    <title>Masuk · Wikventory</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=bricolage-grotesque:600,700,800|instrument-sans:400,500,600,700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <main class="login-page">
        <section class="login-card">
            <a class="login-brand" href="{{ route('login') }}">
                <span class="login-brand-mark">W</span>
                <span>
                    <strong>Wikventory</strong>
                    <small>SMK WIKRAMA BOGOR</small>
                </span>
            </a>

            <div class="login-heading">
                <h1>Masuk ke akun</h1>
                <p>Gunakan akun administrator untuk mengelola inventaris sekolah.</p>
            </div>

            @if ($errors->any())
                <div class="login-error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="post" action="{{ route('login.store') }}" class="login-form">
                @csrf

                <label for="email">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    required
                    autofocus
                >

                <label for="password">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    required
                >

                <label class="remember-option" for="remember">
                    <input id="remember" name="remember" type="checkbox" value="1">
                    <span>Ingat saya</span>
                </label>

                <button type="submit">Masuk</button>
            </form>

            <p class="login-help">Belum punya akun admin? Hubungi pengelola sistem Wikventory.</p>
        </section>
    </main>
</body>
</html>
