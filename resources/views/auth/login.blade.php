<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#242320">
    <title>Masuk · Wikventory</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <main class="login-page">
        <section class="login-showcase" aria-label="Wikventory">
            <a class="login-brand" href="{{ route('login') }}">
                <span class="login-brand-mark">W</span>
                <span>
                    <strong>Wikventory</strong>
                    <small>SMK WIKRAMA BOGOR</small>
                </span>
            </a>

            <div class="login-showcase-content">
                <p class="login-eyebrow">RUANG KENDALI SARANA SEKOLAH</p>
                <h1>Semua aset sekolah, <span>dalam kendali.</span></h1>
                <p>Kelola inventaris dengan lebih rapi, jelas, dan mudah dipantau melalui Wikventory.</p>
                <div class="login-showcase-tags" aria-hidden="true">
                    <span>Inventaris</span>
                    <span>Peminjaman</span>
                    <span>Pemeliharaan</span>
                </div>
            </div>

            <div class="login-showcase-art" aria-hidden="true">
                <span class="showcase-orbit showcase-orbit-one"></span>
                <span class="showcase-orbit showcase-orbit-two"></span>
                <div class="showcase-inventory-card">
                    <span class="showcase-card-mark">W</span>
                    <span class="showcase-card-lines">
                        <i></i>
                        <i></i>
                        <i></i>
                    </span>
                    <span class="showcase-card-bars">
                        <i></i>
                        <i></i>
                        <i></i>
                        <i></i>
                        <i></i>
                    </span>
                </div>
            </div>

            <p class="login-showcase-footer">SMK WIKRAMA BOGOR <span>·</span> WIKVENTORY</p>
        </section>

        <section class="login-panel">
            <div class="login-panel-inner">
                <p class="login-eyebrow login-panel-eyebrow">PORTAL PENGGUNA</p>
                <div class="login-heading">
                    <h2>Selamat datang</h2>
                    <p>Masuk dengan akun Anda untuk melanjutkan.</p>
                </div>

                @if ($errors->any())
                    <div class="login-error" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="post" action="{{ route('login.store') }}" class="login-form">
                    @csrf

                    <label for="nis">NIS</label>
                    <input
                        id="nis"
                        name="nis"
                        type="text"
                        value="{{ old('nis') }}"
                        autocomplete="username"
                        inputmode="numeric"
                        placeholder="Masukkan NIS"
                        required
                        autofocus
                    >

                    <label for="password">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        required
                    >

                    <button type="submit">Masuk</button>
                </form>

                <p class="login-help">Belum punya akun? Hubungi pengelola sistem Wikventory.</p>
                <p class="login-panel-footer">Akses khusus pengguna terdaftar</p>
            </div>
        </section>
    </main>
</body>
</html>
