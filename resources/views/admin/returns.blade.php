@extends('layout.app')

@section('title', 'Pengembalian')
@section('breadcrumb', 'Pengembalian')

@section('content')
    <section class="page-heading">
        <h1>Pengembalian barang</h1>
        <p>Riwayat barang yang sudah dikembalikan oleh peminjam.</p>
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

    <section class="panel module-panel" style="margin-bottom:20px;">
        <h2 class="panel-title">Catat pengembalian</h2>
        <form method="POST" action="{{ route('returns.store') }}" class="borrow-form">
            @csrf
            <div class="form-grid">
                <div class="form-field full">
                    <label for="borrowing_detail_id">Peminjaman dan barang</label>
                    <select id="borrowing_detail_id" name="borrowing_detail_id" required @disabled(count($returnableDetails) === 0)>
                        <option value="">Pilih barang yang dikembalikan</option>
                        @foreach ($returnableDetails as $detail)
                            <option value="{{ $detail['id'] }}" @selected(old('borrowing_detail_id') == $detail['id'])>
                                {{ $detail['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field">
                    <label for="quantity">Jumlah dikembalikan</label>
                    <input id="quantity" name="quantity" type="number" min="1" value="{{ old('quantity', 1) }}" required @disabled(count($returnableDetails) === 0)>
                </div>
                <div class="form-field">
                    <label for="return_date">Tanggal kembali</label>
                    <input id="return_date" name="return_date" type="date" value="{{ old('return_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required @disabled(count($returnableDetails) === 0)>
                </div>
                <div class="form-field">
                    <label for="condition_status">Kondisi setelah diperiksa</label>
                    <select id="condition_status" name="condition_status" required @disabled(count($returnableDetails) === 0)>
                        <option value="baik" @selected(old('condition_status') === 'baik')>Baik</option>
                        <option value="rusak_ringan" @selected(old('condition_status') === 'rusak_ringan')>Rusak ringan</option>
                        <option value="rusak_berat" @selected(old('condition_status') === 'rusak_berat')>Rusak berat</option>
                    </select>
                </div>
                <div class="form-field full">
                    <label for="notes">Catatan pemeriksaan</label>
                    <textarea id="notes" name="notes" rows="3" maxlength="1000" @disabled(count($returnableDetails) === 0)>{{ old('notes') }}</textarea>
                    <span class="form-hint">Barang kondisi rusak akan masuk maintenance dan belum menambah stok tersedia.</span>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top:16px;" @disabled(count($returnableDetails) === 0)>Simpan pengembalian</button>
            @if (count($returnableDetails) === 0)
                <p class="form-hint">Belum ada barang yang siap dikembalikan.</p>
            @endif
        </form>
    </section>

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
                @php
                    $conditionLabels = [
                        'baik' => 'Baik',
                        'rusak_ringan' => 'Rusak ringan',
                        'rusak_berat' => 'Rusak berat',
                    ];
                    $conditionClasses = [
                        'baik' => 'status-success',
                        'rusak_ringan' => 'status-warning',
                        'rusak_berat' => 'status-danger',
                    ];
                @endphp
                <thead>
                    <tr>
                        <th>Kode / Peminjam</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Tanggal kembali</th>
                        <th>Kondisi</th>
                        <th>Catatan</th>
                        <th>Dikonfirmasi oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($returns as $return)
                        <tr>
                            @php
                                $condition = $conditionLabels[$return->condition_status] ?? '-';
                                $conditionClass = $conditionClasses[$return->condition_status] ?? 'status-muted';
                            @endphp
                            <td>
                                <strong>KMB-{{ str_pad((string) $return->id, 4, '0', STR_PAD_LEFT) }}</strong>
                                <span>{{ $return->borrowing?->user?->name ?? '-' }}</span>
                            </td>
                            <td>{{ $return->borrowingDetail?->inventory?->name ?? '-' }}</td>
                            <td>{{ $return->quantity }} {{ $return->borrowingDetail?->inventory?->unit ?? 'unit' }}</td>
                            <td>{{ $return->return_date?->format('d M Y') ?? '-' }}</td>
                            <td><span class="status-pill {{ $conditionClass }}">{{ $condition }}</span></td>
                            <td>{{ $return->notes ?? '-' }}</td>
                            <td>{{ $return->confirmedBy?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-state">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
