@extends('layout.app')

@section('title', 'Edit Peminjaman · Wikventory')
@section('breadcrumb', 'Edit Peminjaman')

@section('content')
    <section class="page-heading">
        <h1>Edit Peminjaman</h1>
        <p>Perbarui pengajuan peminjaman yang masih menunggu persetujuan.</p>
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
        <form action="{{ route('user.borrowings.update', $borrowing) }}" method="POST" class="borrow-form">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-field">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="borrow_date" required
                        value="{{ old('borrow_date', optional($borrowing->borrow_date)->format('Y-m-d')) }}">
                </div>

                <div class="form-field">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="return_date" required
                        value="{{ old('return_date', optional($borrowing->return_date)->format('Y-m-d')) }}">
                </div>

                <div class="form-field full">
                    <label>Keperluan</label>
                    <textarea name="purpose" rows="3" required>{{ old('purpose', $borrowing->purpose) }}</textarea>
                </div>
            </div>

            @php
                $selectedMap = collect($selectedDetails)->keyBy('inventory_id');
            @endphp

            <div class="form-field full">
                <label>Pilih Barang</label>
                <div class="item-picker">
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
                        @php
                            $checked = $selectedMap->has($item['id']);
                            $qty = $checked ? $selectedMap[$item['id']]['quantity'] : 1;
                        @endphp
                        <label class="item-chip" data-item-option data-name="{{ $item['name'] }}" {{ $checked ? '' : 'hidden' }}>
                            <input type="checkbox" name="inventory_ids[]" value="{{ $item['id'] }}"
                                data-quantity="{{ $item['quantity'] }}"
                                data-name="{{ $item['name'] }}"
                                data-selected-qty="{{ $qty }}"
                                {{ $checked ? 'checked' : '' }}>
                            <span class="chip-name">{{ $item['name'] }}</span>
                            <span class="chip-stock">Stok: {{ $item['quantity'] }} {{ $item['unit'] }}</span>
                        </label>
                    @endforeach
                    </div>
                </div>
            </div>

            <div class="form-field full">
                <label>Kuantitas per Barang</label>
                <div class="quantity-list" id="quantityList"></div>
            </div>

            <div class="form-field full">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('user.borrowings') }}" class="btn btn-muted">Batal</a>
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
                        const selectedQty = cb.dataset.selectedQty || 1;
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
                        input.value = selectedQty;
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
