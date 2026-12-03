@extends('layout.app')

@section('title', 'Maintenance')
@section('breadcrumb', 'Maintenance')

@section('content')
    <section class="page-heading">
        <h1>Pemeliharaan barang</h1>
        <p>Catat pemeriksaan, perbaikan, dan penyelesaian maintenance.</p>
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
        <h2 class="panel-title">Catat maintenance</h2>
        <form method="POST" action="{{ route('maintenances.store') }}" class="borrow-form">
            @csrf
            <div class="form-grid">
                <div class="form-field full">
                    <label for="inventory_id">Barang</label>
                    <select id="inventory_id" name="inventory_id" required @disabled($inventoryOptions->isEmpty())>
                        <option value="">Pilih barang</option>
                        @foreach ($inventoryOptions as $inventory)
                            <option value="{{ $inventory->id }}" @selected(old('inventory_id') == $inventory->id)>
                                {{ $inventory->name }} · stok {{ $inventory->quantity }} {{ $inventory->unit }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field">
                    <label for="quantity">Jumlah unit</label>
                    <input id="quantity" name="quantity" type="number" min="1" value="{{ old('quantity', 1) }}" required @disabled($inventoryOptions->isEmpty())>
                </div>
                <div class="form-field">
                    <label for="maintenance_date">Tanggal maintenance</label>
                    <input id="maintenance_date" name="maintenance_date" type="date" value="{{ old('maintenance_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required @disabled($inventoryOptions->isEmpty())>
                </div>
                <div class="form-field full">
                    <label for="description">Kerusakan atau kebutuhan pemeriksaan</label>
                    <textarea id="description" name="description" rows="3" maxlength="2000" required @disabled($inventoryOptions->isEmpty())>{{ old('description') }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top:16px;" @disabled($inventoryOptions->isEmpty())>Simpan catatan</button>
            @if ($inventoryOptions->isEmpty())
                <p class="form-hint">Tidak ada stok tersedia untuk dicatat ke maintenance.</p>
            @else
                <p class="form-hint">Unit dipindahkan dari stok tersedia dan dikembalikan ke stok setelah maintenance selesai.</p>
            @endif
        </form>
    </section>

    <section class="panel module-panel">
        <div class="module-toolbar">
            <label class="search-field">
                <span>Cari maintenance</span>
                <input type="search" placeholder="Kode, barang, atau tindakan" data-table-search>
            </label>
            <span class="result-count">{{ count($maintenances) }} catatan</span>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                @php
                    $statusLabels = [
                        'diajukan' => 'Diajukan',
                        'diperiksa' => 'Diperiksa',
                        'diperbaiki' => 'Diperbaiki',
                        'selesai' => 'Selesai',
                    ];
                    $statusClasses = [
                        'diajukan' => 'status-warning',
                        'diperiksa' => 'status-warning',
                        'diperbaiki' => 'status-info',
                        'selesai' => 'status-success',
                    ];
                @endphp
                <thead>
                    <tr>
                        <th>Kode / Barang</th>
                        <th>Jumlah</th>
                        <th>Keluhan</th>
                        <th>Tindakan perbaikan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($maintenances as $maintenance)
                        <tr>
                            @php
                                $statusLabel = $statusLabels[$maintenance->status] ?? ucfirst((string) $maintenance->status);
                                $statusClass = $statusClasses[$maintenance->status] ?? 'status-muted';
                            @endphp
                            <td>
                                <strong>MNT-{{ str_pad((string) $maintenance->id, 4, '0', STR_PAD_LEFT) }}</strong>
                                <span>{{ $maintenance->inventory?->name ?? '-' }}</span>
                            </td>
                            <td>{{ $maintenance->quantity }} unit</td>
                            <td>{{ $maintenance->description ?? '-' }}</td>
                            <td>{{ $maintenance->repair_action ?? '-' }}</td>
                            <td>{{ $maintenance->maintenance_date?->format('d M Y') ?? '-' }}</td>
                            <td><span class="status-pill {{ $statusClass }}">{{ $statusLabel }}</span></td>
                            <td>
                                @if ($maintenance->status !== 'selesai')
                                    <form method="POST" action="{{ route('maintenances.update', $maintenance->id) }}" style="display:grid;gap:8px;min-width:180px;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" aria-label="Status berikutnya untuk MNT-{{ str_pad((string) $maintenance->id, 4, '0', STR_PAD_LEFT) }}" required>
                                            @if ($maintenance->status === 'diperiksa')
                                                <option value="diperbaiki">Diperbaiki</option>
                                            @endif
                                            <option value="selesai">Selesai</option>
                                        </select>
                                        <input name="repair_action" value="{{ $maintenance->repair_action ?? '' }}" maxlength="2000" placeholder="Tindakan perbaikan" required>
                                        <button type="submit" class="btn btn-sm btn-primary">Perbarui status</button>
                                    </form>
                                @else
                                    <span>-</span>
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
