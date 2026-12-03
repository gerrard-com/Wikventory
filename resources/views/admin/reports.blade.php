@extends('layout.app')

@section('title', 'Laporan')
@section('breadcrumb', 'Laporan')

@section('content')
    <section class="page-heading">
        <h1>Laporan inventaris</h1>
        <p>Ringkasan aktivitas inventaris dan transaksi terbaru.</p>
    </section>

    <section class="stats-grid report-stats" aria-label="Ringkasan laporan">
        @foreach($reportStatistics as $statistic)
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
                    @forelse($reportRows as $row)
                        <tr>
                            @php
                                $activity = $row->type === 'masuk' ? 'Stok masuk' : 'Stok keluar';
                                $quantity = ($row->type === 'masuk' ? '+' : '-').$row->quantity;
                            @endphp
                            <td>{{ $row->created_at?->format('d M Y') ?? '-' }}</td>
                            <td>{{ $activity }}</td>
                            <td>{{ $row->inventory?->name ?? '-' }}</td>
                            <td>{{ $quantity }}</td>
                            <td>{{ $row->user?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-state">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
