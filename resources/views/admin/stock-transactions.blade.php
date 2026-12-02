@extends('layout.app')

@section('title', 'Manajemen Stok')
@section('breadcrumb', 'Manajemen Stok')

@section('content')
    <section class="page-heading">
        <h1>Manajemen stok</h1>
        <p>Pantau riwayat barang masuk dan barang keluar.</p>
    </section>

    <div class="module-note">Data contoh untuk tampilan awal. Transaksi stok belum mengubah jumlah barang.</div>

    <section class="panel module-panel">
        <div class="module-toolbar">
            <label class="search-field">
                <span>Cari transaksi</span>
                <input type="search" placeholder="Kode, barang, atau petugas" data-table-search>
            </label>
            <span class="result-count">{{ count($transactions) }} transaksi</span>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode transaksi</th>
                        <th>Barang</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Petugas</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $transaction)
                        <tr>
                            <td><strong>{{ $transaction['code'] }}</strong></td>
                            <td>{{ $transaction['item'] }}</td>
                            <td><span class="status-pill {{ $transaction['type_class'] }}">{{ $transaction['type'] }}</span></td>
                            <td>{{ $transaction['quantity'] }} unit</td>
                            <td>{{ $transaction['user'] }}</td>
                            <td>{{ $transaction['date'] }}</td>
                            <td>{{ $transaction['description'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
