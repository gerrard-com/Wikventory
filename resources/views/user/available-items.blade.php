@extends('layout.app')

@section('title', 'Barang Tersedia')
@section('breadcrumb', 'Barang Tersedia')

@section('content')
    <section class="page-heading">
        <h1>Barang Tersedia</h1>
        <p>Daftar barang yang tersedia untuk dipinjam.</p>
        <a href="{{ route('user.borrowings') }}" class="btn btn-primary">Ajukan Peminjaman</a>
    </section>

    <section class="panel module-panel">
        <div class="module-toolbar">
            <label class="search-field">
                <span>Cari barang</span>
                <input type="search" placeholder="Nama, kategori, atau PJ" data-table-search>
            </label>
            <span class="result-count">{{ count($items) }} barang</span>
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
                        <th>Nama barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>PJ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            @php
                                $condition = $conditionLabels[$item->condition_status] ?? '-';
                                $conditionClass = $conditionClasses[$item->condition_status] ?? 'status-muted';
                            @endphp
                            <td><strong>{{ $item->name }}</strong></td>
                            <td>{{ $item->category?->name ?? '-' }}</td>
                            <td>{{ $item->quantity }} {{ $item->unit }}</td>
                            <td><span class="status-pill {{ $conditionClass }}">{{ $condition }}</span></td>
                            <td>{{ $item->person_in_charge ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-state">Belum ada barang tersedia.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
