@extends('layout.app')

@section('title', 'Pengembalian')
@section('breadcrumb', 'Pengembalian')

@section('content')
    <section class="page-heading">
        <h1>Pengembalian barang</h1>
        <p>Riwayat barang yang sudah dikembalikan oleh peminjam.</p>
    </section>

    <div class="module-note">Data contoh untuk tampilan awal. Konfirmasi pengembalian belum terhubung ke database.</div>

    <section class="panel module-panel">
        <div class="module-toolbar">
            <label class="search-field">
                <span>Cari pengembalian</span>
                <input type="search" placeholder="Kode, peminjam, atau barang" data-table-search>
            </label>
            <span class="result-count">{{ count($returns) }} pengembalian</span>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode / Peminjam</th>
                        <th>Barang</th>
                        <th>Tanggal kembali</th>
                        <th>Kondisi</th>
                        <th>Catatan</th>
                        <th>Dikonfirmasi oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($returns as $return)
                        <tr>
                            <td><strong>{{ $return['code'] }}</strong><span>{{ $return['borrower'] }}</span></td>
                            <td>{{ $return['item'] }}</td>
                            <td>{{ $return['date'] }}</td>
                            <td><span class="status-pill {{ $return['condition_class'] }}">{{ $return['condition'] }}</span></td>
                            <td>{{ $return['notes'] }}</td>
                            <td>{{ $return['confirmed_by'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
