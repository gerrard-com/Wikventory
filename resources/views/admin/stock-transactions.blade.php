@extends('layout.app')

@section('title', 'Manajemen Stok')
@section('breadcrumb', 'Manajemen Stok')

@section('content')
    <section class="page-heading">
        <h1>Manajemen stok</h1>
        <p>Pantau riwayat barang masuk dan barang keluar.</p>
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
        <h2 class="panel-title">Catat perubahan stok</h2>
        <form method="POST" action="{{ route('stock-transactions.store') }}" class="borrow-form">
            @csrf
            <div class="form-grid">
                <div class="form-field">
                    <label for="inventory_id">Barang</label>
                    <select id="inventory_id" name="inventory_id" required>
                        <option value="">Pilih barang</option>
                        @foreach ($inventoryOptions as $inventory)
                            <option value="{{ $inventory->id }}" @selected(old('inventory_id') == $inventory->id)>
                                {{ $inventory->name }} · stok {{ $inventory->quantity }} {{ $inventory->unit }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field">
                    <label for="type">Jenis transaksi</label>
                    <select id="type" name="type" required>
                        <option value="masuk" @selected(old('type') === 'masuk')>Stok masuk</option>
                        <option value="keluar" @selected(old('type') === 'keluar')>Stok keluar</option>
                    </select>
                </div>
                <div class="form-field">
                    <label for="quantity">Jumlah</label>
                    <input id="quantity" name="quantity" type="number" min="1" value="{{ old('quantity', 1) }}" required>
                </div>
                <div class="form-field">
                    <label for="description">Keterangan</label>
                    <input id="description" name="description" value="{{ old('description') }}" maxlength="1000" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top:16px;" @disabled($inventoryOptions->isEmpty())>Simpan transaksi</button>
            @if ($inventoryOptions->isEmpty())
                <p class="form-hint">Tambahkan barang inventaris sebelum mencatat transaksi stok.</p>
            @endif
        </form>

        <hr style="border:0;border-top:1px solid var(--color-line);margin:24px 0;">

        <div class="module-toolbar">
            <label class="search-field">
                <span>Cari transaksi</span>
                <input type="search" placeholder="Kode, barang, atau petugas" data-table-search>
            </label>
            <span class="result-count">{{ count($transactions) }} transaksi</span>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode transaksi</th>
                        <th>Barang</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Petugas</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            @php
                                $type = 'Keluar';
                                $typeClass = 'status-warning';

                                if ($transaction->type === 'masuk') {
                                    $type = 'Masuk';
                                    $typeClass = 'status-success';
                                }
                            @endphp
                            <td><strong>STK-{{ str_pad((string) $transaction->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
                            <td>{{ $transaction->inventory?->name ?? '-' }}</td>
                            <td><span class="status-pill {{ $typeClass }}">{{ $type }}</span></td>
                            <td>{{ $transaction->quantity }} unit</td>
                            <td>{{ $transaction->user?->name ?? '-' }}</td>
                            <td>{{ $transaction->created_at?->format('d M Y') ?? '-' }}</td>
                            <td>{{ $transaction->description ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-state">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
