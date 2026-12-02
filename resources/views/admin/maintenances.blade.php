@extends('layout.app')

@section('title', 'Maintenance')
@section('breadcrumb', 'Maintenance')

@section('content')
    <section class="page-heading">
        <h1>Pemeliharaan barang</h1>
        <p>Catat pemeriksaan, perbaikan, dan penyelesaian maintenance.</p>
    </section>

    <div class="module-note">Data contoh untuk tampilan awal. Pencatatan dan perubahan status maintenance belum tersimpan.</div>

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
                <thead>
                    <tr>
                        <th>Kode / Barang</th>
                        <th>Jumlah</th>
                        <th>Keluhan</th>
                        <th>Tindakan perbaikan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($maintenances as $maintenance)
                        <tr>
                            <td><strong>{{ $maintenance['code'] }}</strong><span>{{ $maintenance['item'] }}</span></td>
                            <td>{{ $maintenance['quantity'] }} unit</td>
                            <td>{{ $maintenance['description'] }}</td>
                            <td>{{ $maintenance['repair_action'] }}</td>
                            <td>{{ $maintenance['date'] }}</td>
                            <td><span class="status-pill {{ $maintenance['status_class'] }}">{{ $maintenance['status'] }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
