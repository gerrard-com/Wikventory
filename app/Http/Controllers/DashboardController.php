<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $statistics = [
            ['label' => 'Total stok barang', 'value' => '26', 'caption' => '6 jenis barang terdaftar'],
            ['label' => 'Barang tersedia', 'value' => '20', 'caption' => 'Siap untuk dipinjam'],
            ['label' => 'Sedang dipinjam', 'value' => '6', 'caption' => 'Unit dalam peminjaman'],
            ['label' => 'Dalam maintenance', 'value' => '0', 'caption' => 'Tidak ada perbaikan aktif'],
        ];

        $borrowingActivity = [
            ['label' => 'Jul 1', 'count' => 8, 'height' => 28],
            ['label' => 'Jul 2', 'count' => 11, 'height' => 39],
            ['label' => 'Agu 1', 'count' => 14, 'height' => 50],
            ['label' => 'Agu 2', 'count' => 18, 'height' => 64],
            ['label' => 'Sep 1', 'count' => 12, 'height' => 43],
            ['label' => 'Sep 2', 'count' => 16, 'height' => 57],
        ];

        $inventoryConditions = [
            ['label' => 'Baik', 'count' => '26 unit', 'class' => 'condition-good'],
            ['label' => 'Rusak ringan', 'count' => '0 unit', 'class' => 'condition-minor'],
            ['label' => 'Rusak berat', 'count' => '0 unit', 'class' => 'condition-major'],
        ];

        $recentRequests = [
            ['id' => 'INV-2026-0144', 'borrower' => 'Alya Putri', 'item' => 'Alat Angklung · 1 set', 'dates' => '25–27 Sep 2026', 'status' => 'Menunggu'],
            ['id' => 'INV-2026-0143', 'borrower' => 'Rizky Aditya', 'item' => 'Bola Basket Molten · 1 unit', 'dates' => '25–26 Sep 2026', 'status' => 'Menunggu'],
        ];

        $recentActivity = [
            ['date' => '23 Sep, 14.32', 'description' => 'Alya Putri mengajukan Alat Angklung sebanyak 1 set.'],
            ['date' => '23 Sep, 11.20', 'description' => 'Admin Sarpras mencatat stok masuk 2 Bola futsal.'],
            ['date' => '22 Sep, 15.10', 'description' => 'Pengembalian INV-2026-0138 telah dikonfirmasi.'],
        ];

        return view('admin.dashboard', compact(
            'statistics',
            'borrowingActivity',
            'inventoryConditions',
            'recentRequests',
            'recentActivity'
        ));
    }
}
