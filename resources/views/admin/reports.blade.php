@extends('layout.app')

@section('title', 'Laporan')
@section('breadcrumb', 'Laporan')

@section('content')
    <section class="page-heading">
        <h1>Laporan inventaris</h1>
        <p>Ringkasan aktivitas inventaris dan transaksi terbaru.</p>
    </section>

    <div class="module-note">Ringkasan ini menggunakan data contoh dan belum dapat diekspor.</div>

    <section class="stats-grid report-stats" aria-label="Ringkasan laporan">
        @foreach ($reportStatistics as $statistic)
            @include('components.admin.stat-card', $statistic)
        @endforeach
    </section>

    <section class="panel module-panel">
        <div class="module-toolbar">
            <div>
                <h2 class="module-title">Aktivitas terbaru</h2>
                <p class="module-subtitle">Riwayat transaksi inventaris sekolah.</p>
            </div>
            <label class="search-field">
                <span>Cari aktivitas</span>
                <input type="search" placeholder="Jenis aktivitas atau barang" data-table-search>
            </label>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Aktivitas</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Pengguna</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reportRows as $row)
                        <tr>
                            <td>{{ $row['date'] }}</td>
                            <td>{{ $row['activity'] }}</td>
                            <td>{{ $row['item'] }}</td>
                            <td>{{ $row['quantity'] }}</td>
                            <td>{{ $row['user'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
