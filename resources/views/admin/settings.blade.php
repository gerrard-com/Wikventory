@extends('layout.app')

@section('title', 'Pengaturan')
@section('breadcrumb', 'Pengaturan')

@section('content')
    <section class="page-heading">
        <h1>Pengaturan</h1>
        <p>Informasi akun dan identitas sekolah.</p>
    </section>

    <div class="module-note">Informasi di bawah ini hanya data contoh. Pengaturan akun belum terhubung ke proses autentikasi.</div>

    <section class="panel settings-panel">
        <div class="panel-heading">
            <div>
                <h2>Profil administrator</h2>
                <p>Data profil yang digunakan pada aplikasi Wikventory.</p>
            </div>
        </div>
        <dl class="settings-list">
            <div><dt>Nama</dt><dd>{{ $profile['name'] }}</dd></div>
            <div><dt>Email</dt><dd>{{ $profile['email'] }}</dd></div>
            <div><dt>Hak akses</dt><dd>{{ $profile['role'] }}</dd></div>
            <div><dt>Instansi</dt><dd>{{ $profile['school'] }}</dd></div>
        </dl>
    </section>
@endsection
