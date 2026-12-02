@extends('layout.app')

@section('title', 'Dashboard Admin')

@section('content')
    <section class="page-heading">
        <h1>Dashboard Admin</h1>
        <p>Pantau inventaris dan layanan sarpras SMK Wikrama Bogor.</p>
    </section>

    <section class="welcome-banner" aria-label="Ringkasan pengajuan">
        <div>
            <h2>Selamat datang, Admin Sarpras</h2>
            <p>2 pengajuan menunggu ditinjau. Pastikan stok tersedia sebelum menyetujui.</p>
        </div>
        <a class="banner-action" href="#pengajuan">Tinjau pengajuan</a>
    </section>

    <section class="stats-grid" aria-label="Statistik inventaris">
        @foreach ($statistics as $statistic)
            @include('components.admin.stat-card', $statistic)
        @endforeach
    </section>

    <section class="overview-grid">
        <article class="panel activity-chart-panel">
            <div class="panel-heading">
                <div>
                    <h2>Aktivitas peminjaman</h2>
                    <p>Jumlah pengajuan per bulan · Juli–September 2026</p>
                </div>
            </div>
            <div class="activity-chart" role="img" aria-label="Jumlah pengajuan: Juli 8 dan 11, Agustus 14 dan 18, September 12 dan 16">
                @foreach ($borrowingActivity as $point)
                    <div class="chart-column">
                        <span class="chart-count" style="bottom: {{ $point['height'] + 22 }}px">{{ $point['count'] }}</span>
                        <div class="chart-bar {{ $loop->last ? 'chart-bar-highlight' : '' }}" style="height: {{ $point['height'] }}px"></div>
                        <span class="chart-label">{{ $point['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="panel condition-panel">
            <div class="panel-heading">
                <div>
                    <h2>Kondisi inventaris</h2>
                    <p>26 unit tercatat dalam kondisi baik</p>
                </div>
            </div>
            <div class="condition-list">
                @foreach ($inventoryConditions as $condition)
                    <div class="condition-row">
                        <span class="{{ $condition['class'] }}">{{ $condition['label'] }}</span>
                        <strong>{{ $condition['count'] }}</strong>
                    </div>
                @endforeach
            </div>
        </article>
    </section>

    <p class="pending-note">Menunggu persetujuan: 2 pengajuan. Pengajuan belum mengurangi stok sebelum penyerahan dikonfirmasi.</p>

    <section class="panel requests-panel" id="pengajuan">
        <div class="panel-heading requests-heading">
            <h2>Pengajuan terbaru</h2>
        </div>
        <div class="table-scroll">
            <table class="requests-table">
                <thead>
                    <tr>
                        <th scope="col">ID / peminjam</th>
                        <th scope="col">Barang</th>
                        <th scope="col">Jadwal</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentRequests as $request)
                        <tr>
                            <td>
                                <strong>{{ $request['id'] }}</strong>
                                <span>{{ $request['borrower'] }}</span>
                            </td>
                            <td>{{ $request['item'] }}</td>
                            <td>{{ $request['dates'] }}</td>
                            <td><span class="status-badge">{{ $request['status'] }}</span></td>
                            <td><a class="table-action" href="#pengajuan">Tinjau</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="table-footer">Menampilkan {{ count($recentRequests) }} data <span>•</span> Halaman 1 dari 1</p>
    </section>

    <section class="panel latest-activity-panel">
        <div class="panel-heading">
            <h2>Aktivitas dan transaksi terbaru</h2>
        </div>
        <ul class="latest-activity-list">
            @foreach ($recentActivity as $activity)
                <li>
                    <time>{{ $activity['date'] }}</time>
                    <span>·</span>
                    <p>{{ $activity['description'] }}</p>
                </li>
            @endforeach
        </ul>
    </section>
@endsection
