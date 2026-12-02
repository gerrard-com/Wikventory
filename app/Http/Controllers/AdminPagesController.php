<?php

namespace App\Http\Controllers;

class AdminPagesController extends Controller
{
    public function inventories()
    {
        $inventories = [
            ['code' => 'INV-001', 'name' => 'Bola Basket Molten', 'category' => 'Olahraga', 'quantity' => 8, 'unit' => 'buah', 'condition' => 'Baik', 'condition_class' => 'status-success', 'location' => 'Gudang Olahraga'],
            ['code' => 'INV-002', 'name' => 'Angklung', 'category' => 'Seni Budaya', 'quantity' => 4, 'unit' => 'set', 'condition' => 'Baik', 'condition_class' => 'status-success', 'location' => 'Ruang Seni'],
            ['code' => 'INV-003', 'name' => 'Proyektor Epson', 'category' => 'Elektronik', 'quantity' => 3, 'unit' => 'unit', 'condition' => 'Rusak ringan', 'condition_class' => 'status-warning', 'location' => 'Ruang Multimedia'],
            ['code' => 'INV-004', 'name' => 'Bola Futsal', 'category' => 'Olahraga', 'quantity' => 11, 'unit' => 'buah', 'condition' => 'Baik', 'condition_class' => 'status-success', 'location' => 'Gudang Olahraga'],
        ];

        return view('admin.inventories', compact('inventories'));
    }

    public function categories()
    {
        $categories = [
            ['name' => 'Olahraga', 'type' => 'Ekstrakurikuler', 'description' => 'Peralatan kegiatan olahraga sekolah.', 'inventory_count' => 12],
            ['name' => 'Seni Budaya', 'type' => 'Seni budaya', 'description' => 'Peralatan seni dan budaya.', 'inventory_count' => 8],
            ['name' => 'Elektronik', 'type' => 'Ekstrakurikuler', 'description' => 'Perangkat elektronik untuk kegiatan sekolah.', 'inventory_count' => 6],
        ];

        return view('admin.categories', compact('categories'));
    }

    public function stockTransactions()
    {
        $transactions = [
            ['code' => 'STK-0142', 'item' => 'Bola Futsal', 'type' => 'Masuk', 'type_class' => 'status-success', 'quantity' => 2, 'user' => 'Admin Sarpras', 'date' => '22 Nov 2026', 'description' => 'Pengadaan barang baru'],
            ['code' => 'STK-0141', 'item' => 'Bola Basket Molten', 'type' => 'Keluar', 'type_class' => 'status-warning', 'quantity' => 1, 'user' => 'Admin Sarpras', 'date' => '21 Nov 2026', 'description' => 'Penyesuaian stok'],
            ['code' => 'STK-0140', 'item' => 'Angklung', 'type' => 'Masuk', 'type_class' => 'status-success', 'quantity' => 1, 'user' => 'Admin Sarpras', 'date' => '20 Nov 2026', 'description' => 'Pengembalian barang layak pakai'],
        ];

        return view('admin.stock-transactions', compact('transactions'));
    }

    public function borrowings()
    {
        $borrowings = [
            ['code' => 'PIN-0144', 'borrower' => 'Alya Putri', 'item' => 'Angklung · 1 set', 'borrow_date' => '25 Nov 2026', 'return_date' => '27 Nov 2026', 'purpose' => 'Latihan pentas seni', 'status' => 'Menunggu', 'status_class' => 'status-warning'],
            ['code' => 'PIN-0143', 'borrower' => 'Rizky Aditya', 'item' => 'Bola Basket · 2 buah', 'borrow_date' => '24 Nov 2026', 'return_date' => '26 Nov 2026', 'purpose' => 'Latihan ekstrakurikuler', 'status' => 'Disetujui', 'status_class' => 'status-info'],
            ['code' => 'PIN-0142', 'borrower' => 'Nadia Putri', 'item' => 'Proyektor Epson · 1 unit', 'borrow_date' => '20 Nov 2026', 'return_date' => '20 Nov 2026', 'purpose' => 'Presentasi kelas', 'status' => 'Dipinjam', 'status_class' => 'status-primary'],
            ['code' => 'PIN-0141', 'borrower' => 'Dimas Saputra', 'item' => 'Bola Futsal · 1 buah', 'borrow_date' => '18 Nov 2026', 'return_date' => '19 Nov 2026', 'purpose' => 'Latihan futsal', 'status' => 'Selesai', 'status_class' => 'status-success'],
        ];

        return view('admin.borrowings', compact('borrowings'));
    }

    public function returns()
    {
        $returns = [
            ['code' => 'KMB-0138', 'borrower' => 'Dimas Saputra', 'item' => 'Bola Futsal · 1 buah', 'date' => '19 Nov 2026', 'condition' => 'Baik', 'condition_class' => 'status-success', 'notes' => 'Barang kembali lengkap.', 'confirmed_by' => 'Admin Sarpras'],
            ['code' => 'KMB-0137', 'borrower' => 'Nadia Putri', 'item' => 'Tripod Kamera · 1 unit', 'date' => '18 Nov 2026', 'condition' => 'Rusak ringan', 'condition_class' => 'status-warning', 'notes' => 'Pengunci kaki tripod longgar.', 'confirmed_by' => 'Admin Sarpras'],
        ];

        return view('admin.returns', compact('returns'));
    }

    public function maintenances()
    {
        $maintenances = [
            ['code' => 'MNT-0021', 'item' => 'Proyektor Epson', 'quantity' => 1, 'description' => 'Gambar terlihat redup saat digunakan.', 'repair_action' => 'Pemeriksaan lampu proyektor', 'status' => 'Diperiksa', 'status_class' => 'status-warning', 'date' => '22 Nov 2026'],
            ['code' => 'MNT-0020', 'item' => 'Tripod Kamera', 'quantity' => 1, 'description' => 'Pengunci kaki tripod longgar.', 'repair_action' => 'Pengencangan pengunci', 'status' => 'Diperbaiki', 'status_class' => 'status-info', 'date' => '20 Nov 2026'],
            ['code' => 'MNT-0019', 'item' => 'Mikrofon Wireless', 'quantity' => 2, 'description' => 'Pemeriksaan rutin perangkat.', 'repair_action' => 'Pembersihan dan uji suara', 'status' => 'Selesai', 'status_class' => 'status-success', 'date' => '17 Nov 2026'],
        ];

        return view('admin.maintenances', compact('maintenances'));
    }

    public function reports()
    {
        $reportStatistics = [
            ['label' => 'Total barang', 'value' => '26', 'caption' => 'Tersebar di 3 kategori'],
            ['label' => 'Transaksi bulan ini', 'value' => '18', 'caption' => 'Stok masuk dan keluar'],
            ['label' => 'Peminjaman selesai', 'value' => '12', 'caption' => 'Pada November 2026'],
            ['label' => 'Perlu perbaikan', 'value' => '2', 'caption' => 'Sedang ditangani'],
        ];

        $reportRows = [
            ['date' => '22 Nov 2026', 'activity' => 'Stok masuk', 'item' => 'Bola Futsal', 'quantity' => '+2', 'user' => 'Admin Sarpras'],
            ['date' => '21 Nov 2026', 'activity' => 'Peminjaman', 'item' => 'Bola Basket Molten', 'quantity' => '-2', 'user' => 'Rizky Aditya'],
            ['date' => '20 Nov 2026', 'activity' => 'Pengembalian', 'item' => 'Tripod Kamera', 'quantity' => '+1', 'user' => 'Nadia Putri'],
            ['date' => '19 Nov 2026', 'activity' => 'Maintenance', 'item' => 'Proyektor Epson', 'quantity' => '1 unit', 'user' => 'Admin Sarpras'],
        ];

        return view('admin.reports', compact('reportStatistics', 'reportRows'));
    }

    public function settings()
    {
        $profile = [
            'name' => 'Admin Sarpras',
            'email' => 'sarpras@smkwikrama.sch.id',
            'role' => 'Administrator',
            'school' => 'SMK Wikrama Bogor',
        ];

        return view('admin.settings', compact('profile'));
    }
}
