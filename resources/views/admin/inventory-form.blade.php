@extends('layout.app')

@section('title', $isEditing ? 'Ubah Inventaris' : 'Tambah Inventaris')
@section('breadcrumb', 'Inventaris')

@section('content')
    <section class="page-heading">
        <h1>{{ $isEditing ? 'Ubah barang' : 'Tambah barang' }}</h1>
        <p>{{ $isEditing ? 'Perbarui informasi barang inventaris.' : 'Catat barang baru beserta stok awalnya.' }}</p>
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
            action="{{ $isEditing ? route('inventories.update', $inventory) : route('inventories.store') }}"
            class="borrow-form"
        >
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-field">
                    <label for="name">Nama barang</label>
                    <input id="name" name="name" value="{{ old('name', $inventory->name) }}" maxlength="150" required>
                </div>
                <div class="form-field">
                    <label for="category_id">Kategori</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $inventory->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field">
                    <label for="unit">Satuan</label>
                    <input id="unit" name="unit" value="{{ old('unit', $inventory->unit) }}" maxlength="30" required>
                </div>
                @if ($isEditing)
                    <div class="form-field">
                        <label>Stok saat ini</label>
                        <input value="{{ $inventory->quantity }} {{ $inventory->unit }}" disabled>
                        <span class="form-hint">Ubah stok melalui menu Manajemen Stok agar riwayat transaksi tercatat.</span>
                    </div>
                @else
                    <div class="form-field">
                        <label for="initial_quantity">Stok awal</label>
                        <input id="initial_quantity" name="initial_quantity" type="number" min="0" value="{{ old('initial_quantity', 0) }}" required>
                        <span class="form-hint">Stok awal akan otomatis dicatat sebagai transaksi masuk.</span>
                    </div>
                @endif
                <div class="form-field">
                    <label for="condition_status">Kondisi</label>
                    <select id="condition_status" name="condition_status" required>
                        @foreach (['baik' => 'Baik', 'rusak_ringan' => 'Rusak ringan', 'rusak_berat' => 'Rusak berat'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('condition_status', $inventory->condition_status ?? 'baik') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field">
                    <label for="location">Lokasi</label>
                    <input id="location" name="location" value="{{ old('location', $inventory->location) }}" maxlength="100" required>
                </div>
                <div class="form-field">
                    <label for="person_in_charge">Penanggung jawab</label>
                    <input id="person_in_charge" name="person_in_charge" value="{{ old('person_in_charge', $inventory->person_in_charge) }}" maxlength="150">
                </div>
                <div class="form-field full">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description" rows="4" maxlength="5000">{{ old('description', $inventory->description) }}</textarea>
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:20px;align-items:center;">
                <button type="submit" class="btn btn-primary">{{ $isEditing ? 'Simpan perubahan' : 'Tambah barang' }}</button>
                <a href="{{ route('inventories') }}" class="btn btn-muted">Batal</a>
            </div>
        </form>
    </section>
@endsection
