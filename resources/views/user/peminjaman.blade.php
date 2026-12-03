@extends('layout.app')

@section('title', 'Peminjaman Saya · Wikventory')
@section('breadcrumb', 'Peminjaman Saya')

@section('content')
    <section class="page-heading">
        <h1>Peminjaman Saya</h1>
        <p>Lihat dan ajukan peminjaman barang inventaris.</p>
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
            <span class="result-count">{{ count($borrowings) }} pengajuan</span>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Barang</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Keperluan</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($borrowings as $borrowing)
                        <tr>
                            <td><strong>{{ $borrowing['code'] }}</strong></td>
                            <td>{{ $borrowing['item'] }}</td>
                            <td>{{ $borrowing['borrow_date'] }}</td>
                            <td>{{ $borrowing['return_date'] }}</td>
                            <td>{{ $borrowing['purpose'] }}</td>
                            <td>
                                <span class="status-pill {{ $borrowing['status_class'] }}">
                                    {{ $borrowing['status'] }}
                                </span>
                                @if ($borrowing['status_raw'] === 'rejected' && $borrowing['rejection_reason'])
                                    <p class="rejection-note">
                                        <strong>Catatan admin:</strong> {{ $borrowing['rejection_reason'] }}
                                    </p>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($borrowing['status_raw'] === 'pending')
                                    <a href="{{ route('user.borrowings.edit', $borrowing['id']) }}" class="btn btn-sm btn-primary">Edit</a>
                                    <form action="{{ route('user.borrowings.destroy', $borrowing['id']) }}" method="POST" style="display:inline" onsubmit="return confirm('Batalkan peminjaman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Batalkan</button>
                                    </form>
                                @else
                                    <span class="btn btn-sm btn-muted" disabled>-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-state">Belum ada pengajuan peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel module-panel">
        <h2 class="panel-title">Ajukan Peminjaman Baru</h2>

        <form action="{{ route('user.borrowings.store') }}" method="POST" class="borrow-form">
            @csrf

            <div class="form-grid">
                <div class="form-field">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="borrow_date" required value="{{ old('borrow_date') }}">
                </div>

                <div class="form-field">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="return_date" required value="{{ old('return_date') }}">
                </div>

                <div class="form-field full">
                    <label>Keperluan</label>
                    <textarea name="purpose" rows="3" required>{{ old('purpose') }}</textarea>
                </div>
            </div>

            <div class="form-field full">
                <label>Pilih Barang</label>
                <div class="item-picker">
                    @if (! empty($availableItems))
                        <div class="form-field">
                            <label for="inventorySearch">Cari barang</label>
                            <input
                                id="inventorySearch"
                                type="search"
                                data-item-search
                                autocomplete="off"
                                placeholder="Contoh: basket"
                                aria-describedby="itemSearchStatus"
                            >
                            <p class="form-hint" id="itemSearchStatus" data-item-search-status role="status" aria-live="polite">
                                Ketik nama barang untuk menampilkan pilihan.
                            </p>
                        </div>
                        <div class="item-search-results">
                        @foreach ($availableItems as $item)
                            <label class="item-chip" data-item-option data-name="{{ $item['name'] }}" hidden>
                                <input type="checkbox" name="inventory_ids[]" value="{{ $item['id'] }}"
                                    data-quantity="{{ $item['quantity'] }}"
                                    data-name="{{ $item['name'] }}">
                                <span class="chip-name">{{ $item['name'] }}</span>
                                <span class="chip-stock">Stok: {{ $item['quantity'] }} {{ $item['unit'] }}</span>
                            </label>
                        @endforeach
                        </div>
                    @else
                        <p class="empty-state">Tidak ada barang tersedia saat ini.</p>
                    @endif
                </div>
                <div class="form-hint">Kuantitas default 1 per barang, bisa diubah di bawah.</div>
            </div>

            <div class="form-field full">
                <label>Kuantitas per Barang</label>
                <div class="quantity-list" id="quantityList">
                    <!-- akan diisi oleh JavaScript berdasarkan checkbox yang dipilih -->
                </div>
            </div>

            <div class="form-field full">
                <button type="submit" class="btn btn-primary">Ajukan Peminjaman</button>
            </div>
        </form>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const itemSearch = document.querySelector('[data-item-search]');
            const itemOptions = document.querySelectorAll('[data-item-option]');
            const checkboxes = document.querySelectorAll('input[name="inventory_ids[]"]');
            const quantityList = document.getElementById('quantityList');
            const searchStatus = document.querySelector('[data-item-search-status]');

            function renderQuantities() {
                quantityList.innerHTML = '';
                checkboxes.forEach(function (cb) {
                    if (cb.checked) {
                        const name = cb.dataset.name;
                        const max = cb.dataset.quantity;
                        const field = document.createElement('div');
                        const label = document.createElement('label');
                        const itemName = document.createElement('strong');
                        const input = document.createElement('input');

                        field.className = 'form-field';
                        itemName.textContent = name;
                        label.append('Kuantitas untuk ', itemName, ' (maks ', max, ')');
                        input.type = 'number';
                        input.name = 'quantities[]';
                        input.min = '1';
                        input.max = max;
                        input.value = '1';
                        input.required = true;
                        field.append(label, input);
                        quantityList.appendChild(field);
                    }
                });
            }

            function filterItems() {
                const query = itemSearch.value.trim().toLocaleLowerCase();
                let matchingCount = 0;
                let selectedCount = 0;

                itemOptions.forEach(function (option) {
                    const checkbox = option.querySelector('input[type="checkbox"]');
                    const matchesSearch = query !== '' && option.dataset.name.toLocaleLowerCase().includes(query);

                    matchingCount += Number(matchesSearch);
                    selectedCount += Number(checkbox.checked);
                    option.classList.toggle('is-selected', checkbox.checked);
                    option.hidden = !matchesSearch && !checkbox.checked;
                });

                if (query === '') {
                    searchStatus.textContent = selectedCount > 0
                        ? selectedCount + ' barang dipilih. Cari barang lain atau ubah pilihan.'
                        : 'Ketik nama barang untuk menampilkan pilihan.';
                } else if (matchingCount === 0) {
                    searchStatus.textContent = 'Barang tidak ditemukan.';
                } else {
                    searchStatus.textContent = matchingCount + ' barang ditemukan.';
                }
            }

            itemSearch.addEventListener('input', filterItems);
            checkboxes.forEach(function (cb) {
                cb.addEventListener('change', function () {
                    renderQuantities();
                    filterItems();
                });
            });

            renderQuantities();
            filterItems();
        });
    </script>
@endsection
