@extends('layout.app')

@section('title', 'Tinjau Pengajuan')
@section('breadcrumb', 'Tinjau Pengajuan')

@section('content')
    <section class="page-heading">
        <h1>Tinjau Pengajuan</h1>
        <p>Periksa detail peminjaman sebelum menyetujui atau menolaknya.</p>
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
        <div class="panel-heading">
            <div>
                <h2>{{ 'PIN-'.str_pad((string) $borrowing->id, 4, '0', STR_PAD_LEFT) }}</h2>
                <p>{{ $borrowing->user?->name ?? 'Pengguna tidak ditemukan' }}</p>
            </div>
            <a href="{{ route('borrowings') }}" class="btn btn-muted">Kembali ke daftar</a>
        </div>

        <dl class="review-summary">
            <div>
                <dt>Status</dt>
                <dd><span class="status-pill {{ $statusClass }}">{{ $statusLabel }}</span></dd>
            </div>
            <div>
                <dt>Tanggal pinjam</dt>
                <dd>{{ optional($borrowing->borrow_date)->format('d M Y') ?? '-' }}</dd>
            </div>
            <div>
                <dt>Tanggal kembali</dt>
                <dd>{{ optional($borrowing->return_date)->format('d M Y') ?? '-' }}</dd>
            </div>
            <div>
                <dt>Keperluan</dt>
                <dd>{{ $borrowing->purpose }}</dd>
            </div>
        </dl>

        <h3 class="review-items-title">Barang yang diajukan</h3>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Jumlah diajukan</th>
                        <th>Stok saat ini</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($borrowing->details as $detail)
                        <tr>
                            <td>{{ $detail->inventory?->name ?? 'Barang tidak tersedia' }}</td>
                            <td>{{ $detail->quantity }} {{ $detail->inventory?->unit ?? '' }}</td>
                            <td>{{ $detail->inventory?->quantity ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-state">Tidak ada detail barang pada pengajuan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($borrowing->status === 'rejected' && $borrowing->rejection_reason)
            <div class="rejection-note">
                <strong>Catatan penolakan</strong>
                <p>{{ $borrowing->rejection_reason }}</p>
            </div>
        @endif

        @if ($borrowing->status === 'pending')
            <div class="review-actions">
                <form action="{{ route('borrowings.approve', $borrowing) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success" onclick="return confirm('Setujui peminjaman ini?')">
                        Setujui peminjaman
                    </button>
                </form>

                <form action="{{ route('borrowings.reject', $borrowing) }}" method="POST">
                    @csrf
                    <div class="form-field">
                        <label for="rejection_reason">Catatan penolakan (wajib diisi)</label>
                        <textarea
                            id="rejection_reason"
                            name="rejection_reason"
                            rows="4"
                            maxlength="1000"
                            required
                        >{{ old('rejection_reason') }}</textarea>
                        @error('rejection_reason')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-danger">Tolak pengajuan</button>
                </form>
            </div>
        @elseif ($borrowing->status === 'approved')
            <form action="{{ route('borrowings.handover', $borrowing) }}" method="POST" style="margin-top:24px;">
                @csrf
                <button type="submit" class="btn btn-success" onclick="return confirm('Konfirmasi barang diserahkan? Stok akan dikurangi.')">
                    Konfirmasi penyerahan barang
                </button>
            </form>
        @elseif ($borrowing->status === 'borrowed')
            <div class="rejection-note" style="border-color:var(--color-lime);">
                Barang sudah diserahkan. <a class="table-action" href="{{ route('returns') }}">Catat pengembalian</a>
            </div>
        @endif
    </section>
@endsection
