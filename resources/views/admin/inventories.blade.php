@extends('layout.app')

@section('title', 'Inventaris')
@section('breadcrumb', 'Inventaris')

@section('content')
    <section class="page-heading">
        <h1>Inventaris</h1>
        <p>Daftar barang dan informasi kondisi aset sekolah.</p>
    </section>

    <div class="module-note">Data contoh untuk tampilan awal. Form tambah dan ubah barang belum terhubung ke database.</div>

    <section class="panel module-panel">
        <div class="module-toolbar">
            <label class="search-field">
                <span>Cari barang</span>
                <input type="search" placeholder="Nama, kategori, atau lokasi" data-table-search>
            </label>
            <span class="result-count">{{ count($inventories) }} barang</span>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode / Nama barang</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($inventories as $inventory)
                        <tr>
                            <td><strong>{{ $inventory['code'] }}</strong><span>{{ $inventory['name'] }}</span></td>
                            <td>{{ $inventory['category'] }}</td>
                            <td>{{ $inventory['quantity'] }} {{ $inventory['unit'] }}</td>
                            <td><span class="status-pill {{ $inventory['condition_class'] }}">{{ $inventory['condition'] }}</span></td>
                            <td>{{ $inventory['location'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
