@extends('layout.app')

@section('title', 'Peminjaman')
@section('breadcrumb', 'Peminjaman')

@section('content')
    <section class="page-heading">
        <h1>Peminjaman</h1>
        <p>Pantau pengajuan dan status peminjaman barang.</p>
    </section>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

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
                @php
                    $statusLabels = [
                        'pending' => 'Menunggu',
                        'approved' => 'Disetujui',
                        'borrowed' => 'Dipinjam',
                        'returned' => 'Selesai',
                        'rejected' => 'Ditolak',
                    ];
                    $statusClasses = [
                        'pending' => 'status-warning',
                        'approved' => 'status-info',
                        'borrowed' => 'status-primary',
                        'returned' => 'status-success',
                        'rejected' => 'status-danger',
                    ];
                @endphp
                <thead>
                    <tr>
                        <th>Kode / Peminjam</th>
                        <th>Barang</th>
                        <th>Tanggal pinjam</th>
                        <th>Tanggal kembali</th>
                        <th>Keperluan</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $borrowing)
                        <tr>
                            @php
                                $statusLabel = $statusLabels[$borrowing->status] ?? ucfirst((string) $borrowing->status);
                                $statusClass = $statusClasses[$borrowing->status] ?? 'status-muted';
                            @endphp
                            <td>
                                <strong>PIN-{{ str_pad((string) $borrowing->id, 4, '0', STR_PAD_LEFT) }}</strong>
                                <span>{{ $borrowing->user?->name ?? '-' }}</span>
                            </td>
                            <td>
                                @forelse ($borrowing->details as $detail)
                                    {{ $detail->inventory?->name ?? 'Barang' }} · {{ $detail->quantity }}@unless ($loop->last), @endunless
                                @empty
                                    -
                                @endforelse
                            </td>
                            <td>{{ $borrowing->borrow_date?->format('d M Y') ?? '-' }}</td>
                            <td>{{ $borrowing->return_date?->format('d M Y') ?? '-' }}</td>
                            <td>{{ $borrowing->purpose ?? '-' }}</td>
                            <td><span class="status-pill {{ $statusClass }}">{{ $statusLabel }}</span></td>
                            <td class="text-center">
                                <a href="{{ route('borrowings.show', $borrowing->id) }}" class="btn btn-sm btn-primary">
                                    {{ $borrowing->status === 'pending' ? 'Tinjau' : 'Detail' }}
                                </a>
                                @if ($borrowing->status === 'pending')
                                    <form action="{{ route('borrowings.destroy', $borrowing->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus pengajuan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-state">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
