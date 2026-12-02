@extends('layout.app')

@section('title', 'Peminjaman')
@section('breadcrumb', 'Peminjaman')

@section('content')
    <section class="page-heading">
        <h1>Peminjaman</h1>
        <p>Pantau pengajuan dan status peminjaman barang.</p>
    </section>

    <div class="module-note">Data contoh untuk tampilan awal. Persetujuan dan perubahan status belum terhubung ke database.</div>

    <section class="panel module-panel">
        <div class="module-toolbar">
            <label class="search-field">
                <span>Cari peminjaman</span>
                <input type="search" placeholder="Kode, peminjam, atau barang" data-table-search>
            </label>
            <span class="result-count">{{ count($borrowings) }} peminjaman</span>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode / Peminjam</th>
                        <th>Barang</th>
                        <th>Tanggal pinjam</th>
                        <th>Tanggal kembali</th>
                        <th>Keperluan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($borrowings as $borrowing)
                        <tr>
                            <td><strong>{{ $borrowing['code'] }}</strong><span>{{ $borrowing['borrower'] }}</span></td>
                            <td>{{ $borrowing['item'] }}</td>
                            <td>{{ $borrowing['borrow_date'] }}</td>
                            <td>{{ $borrowing['return_date'] }}</td>
                            <td>{{ $borrowing['purpose'] }}</td>
                            <td><span class="status-pill {{ $borrowing['status_class'] }}">{{ $borrowing['status'] }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
