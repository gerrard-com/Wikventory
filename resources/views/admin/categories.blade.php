@extends('layout.app')

@section('title', 'Kategori')
@section('breadcrumb', 'Kategori')

@section('content')
    <section class="page-heading">
        <h1>Kategori barang</h1>
        <p>Kelompokkan inventaris berdasarkan jenis kegiatan sekolah.</p>
    </section>

    <div class="module-note">Data contoh untuk tampilan awal. Pengelolaan kategori belum terhubung ke database.</div>

    <section class="panel module-panel">
        <div class="module-toolbar">
            <label class="search-field">
                <span>Cari kategori</span>
                <input type="search" placeholder="Nama atau jenis kategori" data-table-search>
            </label>
            <span class="result-count">{{ count($categories) }} kategori</span>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama kategori</th>
                        <th>Jenis</th>
                        <th>Deskripsi</th>
                        <th>Jumlah inventaris</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td><strong>{{ $category['name'] }}</strong></td>
                            <td>{{ $category['type'] }}</td>
                            <td>{{ $category['description'] }}</td>
                            <td>{{ $category['inventory_count'] }} barang</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
