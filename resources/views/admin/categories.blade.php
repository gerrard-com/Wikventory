@extends('layout.app')

@section('title', 'Kategori')
@section('breadcrumb', 'Kategori')

@section('content')
    <section class="page-heading">
        <h1>Kategori barang</h1>
        <p>Kelompokkan inventaris berdasarkan jenis kegiatan sekolah.</p>
        <a href="{{ route('categories.create') }}" class="btn btn-primary" style="margin-top:12px;">Tambah kategori</a>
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
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td>{{ $category->type }}</td>
                            <td>{{ $category->description ?? '-' }}</td>
                            <td>{{ $category->inventories_count }} barang</td>
                            <td>
                                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                                    <a class="table-action" href="{{ route('categories.edit', $category->id) }}">Ubah</a>
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini? Kategori yang masih digunakan tidak dapat dihapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-state">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
