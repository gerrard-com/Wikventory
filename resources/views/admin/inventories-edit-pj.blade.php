@extends('layout.app')

@section('title', 'Atur PJ Barang')
@section('breadcrumb', 'Inventaris')

@section('content')
    <section class="page-heading">
        <h1>Atur Penanggung Jawab</h1>
        <p>Perbarui PJ untuk barang inventaris.</p>
    </section>

    <section class="panel module-panel">
        <div class="panel-heading">
            <div>
                <h2>{{ $inventory->name }}</h2>
                <p>Kategori: {{ $inventory->category?->name ?? '-' }} · Stok: {{ $inventory->quantity }} {{ $inventory->unit }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('inventories.pj.update', $inventory) }}" class="settings-form" style="margin-top:16px; display:grid; gap:12px; max-width:520px;">
            @csrf
            @method('PUT')

            <label for="person_in_charge" style="display:grid; gap:6px;">
                <span>Penanggung Jawab (PJ)</span>
                <input
                    id="person_in_charge"
                    name="person_in_charge"
                    type="text"
                    value="{{ old('person_in_charge', $inventory->person_in_charge) }}"
                    placeholder="Kosongkan jika belum ada PJ"
                    maxlength="150"
                    style="padding:10px 12px; border:1px solid var(--color-line, #d7ddd0); border-radius:10px; background:transparent; color:inherit;"
                >
            </label>

            @error('person_in_charge')
                <p style="color:#ff7b7b; margin:0;">{{ $message }}</p>
            @enderror

            <div style="display:flex; gap:10px; align-items:center;">
                <button type="submit" class="banner-action" style="border:0; cursor:pointer;">Simpan</button>
                <a href="{{ route('inventories') }}" class="table-action">Batal</a>
            </div>
        </form>
    </section>
@endsection
