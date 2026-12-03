@extends('layout.app')

@section('title', 'Dashboard Admin')

@section('content')
    <section class="page-heading">
        <h1>Dashboard Admin</h1>
        <p>Pantau inventaris dan layanan sarpras SMK Wikrama Bogor.</p>
    </section>

    <section class="welcome-banner" aria-label="Ringkasan pengajuan">
        <div>
            <h2>Selamat datang, {{ auth()->user()?->name ?? 'Pengguna' }}</h2>
            <p>{{ collect($recentRequests)->count() }} pengajuan terbaru ditampilkan. Pastikan data inventaris selalu diperbarui.</p>
        </div>
        <a class="banner-action" href="#pengajuan">Lihat pengajuan</a>
    </section>

    <section class="stats-grid dashboard-stats" aria-label="Statistik inventaris dan peminjaman">
        @foreach ($statistics as $statistic)
            @include('components.admin.stat-card', $statistic)
        @endforeach
    </section>

    <section class="overview-grid">
        <article class="panel activity-chart-panel">
            <div class="panel-heading">
                <div>
                    <h2>Aktivitas peminjaman</h2>
                    <p>Jumlah pengajuan per bulan · 6 bulan terakhir</p>
                </div>
            </div>
            <div class="activity-chart">
                <canvas
                    id="borrowing-activity-chart"
                    role="img"
                    aria-label="Jumlah pengajuan selama enam bulan terakhir: {{ collect($borrowingActivity)->map(fn ($point) => $point['label'].': '.$point['count'])->implode(', ') }}"
                ></canvas>
                <script type="application/json" id="borrowing-activity-data">@json($borrowingActivity)</script>
            </div>
        </article>

        <article class="panel condition-panel">
            <div class="panel-heading">
                <div>
                    <h2>Kondisi inventaris</h2>
                    <p>Ringkasan kondisi barang berdasarkan data inventaris.</p>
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

    <p class="pending-note">Pengajuan belum mengurangi stok sebelum penyerahan dikonfirmasi.</p>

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
                    @forelse ($recentRequests as $request)
                        <tr>
                            <td>
                                <strong>{{ $request['id'] }}</strong>
                                <span>{{ $request['borrower'] }}</span>
                            </td>
                            <td>{{ $request['item'] }}</td>
                            <td>{{ $request['dates'] }}</td>
                            <td><span class="status-badge">{{ $request['status'] }}</span></td>
                            <td>
                                @if (in_array(auth()->user()?->role, ['admin', 'guru_pembimbing', 'guru'], true))
                                    <a class="table-action" href="{{ route('borrowings.show', $request['borrowing_id']) }}">Tinjau</a>
                                @else
                                    <span>-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">Belum ada pengajuan.</td>
                        </tr>
                    @endforelse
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
            @forelse ($recentActivity as $activity)
                <li>
                    <time>{{ $activity['date'] }}</time>
                    <span>·</span>
                    <p>{{ $activity['description'] }}</p>
                </li>
            @empty
                <li class="empty-state">Belum ada aktivitas.</li>
            @endforelse
        </ul>
    </section>
@endsection
