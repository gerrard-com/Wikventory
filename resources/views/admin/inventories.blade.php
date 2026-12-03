@extends('layout.app')

@section('title', 'Inventaris')
@section('breadcrumb', 'Inventaris')

@section('content')
    <section class="page-heading">
        <h1>Inventaris</h1>
        <p>Daftar barang, status, stok, dan penanggung jawab.</p>
        <a href="{{ route('inventories.create') }}" class="btn btn-primary" style="margin-top:12px;">Tambah barang</a>
    </section>

    @if (session('status'))
        <div class="module-note" style="margin-bottom:16px;">{{ session('status') }}</div>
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
                <span>Cari barang</span>
                <input type="search" placeholder="Nama, kategori, lokasi, atau PJ" data-table-search>
            </label>
            <span class="result-count">{{ count($inventories) }} barang</span>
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
                        <th>Kode / Nama barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Lokasi</th>
                        <th>PJ</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inventories as $inventory)
                        <tr>
                            @php
                                $condition = $conditionLabels[$inventory->condition_status] ?? '-';
                                $conditionClass = $conditionClasses[$inventory->condition_status] ?? 'status-muted';
                            @endphp
                            <td>
                                <strong>INV-{{ str_pad((string) $inventory->id, 3, '0', STR_PAD_LEFT) }}</strong>
                                <span>{{ $inventory->name }}</span>
                                @if ($inventory->description !== null)
                                    <small>{{ $inventory->description }}</small>
                                @endif
                            </td>
                            <td>{{ $inventory->category?->name ?? '-' }}</td>
                            <td>{{ $inventory->quantity }} {{ $inventory->unit }}</td>
                            <td><span class="status-pill {{ $conditionClass }}">{{ $condition }}</span></td>
                            <td>{{ $inventory->location }}</td>
                            <td>{{ $inventory->person_in_charge ?: '-' }}</td>
                            <td>
                                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                                    <a class="table-action" href="{{ route('inventories.edit', $inventory->id) }}">Ubah</a>
                                    <a class="table-action" href="{{ route('inventories.pj.edit', $inventory->id) }}">Atur PJ</a>
                                    <form action="{{ route('inventories.destroy', $inventory->id) }}" method="POST" onsubmit="return confirm('Hapus barang ini? Barang dengan stok atau riwayat tidak dapat dihapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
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
