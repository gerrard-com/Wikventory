@extends('layout.app')

@section('title', $isEditing ? 'Ubah Kategori' : 'Tambah Kategori')
@section('breadcrumb', 'Kategori')

@section('content')
    <section class="page-heading">
        <h1>{{ $isEditing ? 'Ubah kategori' : 'Tambah kategori' }}</h1>
        <p>Kelompokkan barang inventaris berdasarkan kegiatan sekolah.</p>
    </section>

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
        <form
            method="POST"
            action="{{ $isEditing ? route('categories.update', $category) : route('categories.store') }}"
            class="borrow-form"
        >
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-field">
                    <label for="name">Nama kategori</label>
                    <input id="name" name="name" value="{{ old('name', $category->name) }}" maxlength="100" required>
                </div>
                <div class="form-field">
                    <label for="type">Jenis kategori</label>
                    <input id="type" name="type" value="{{ old('type', $category->type) }}" maxlength="50" placeholder="Contoh: Olahraga atau Seni" required>
                </div>
                <div class="form-field full">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description" rows="4" maxlength="2000">{{ old('description', $category->description) }}</textarea>
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:20px;align-items:center;">
                <button type="submit" class="btn btn-primary">{{ $isEditing ? 'Simpan perubahan' : 'Tambah kategori' }}</button>
                <a href="{{ route('categories') }}" class="btn btn-muted">Batal</a>
            </div>
        </form>
    </section>
@endsection
