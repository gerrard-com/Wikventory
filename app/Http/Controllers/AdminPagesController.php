<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Maintenance;
use App\Models\ReturnItem;
use App\Models\StockTransaction;
use Illuminate\Http\Request;

class AdminPagesController extends Controller
{
    public function inventories()
    {
        $inventories = Inventory::with('category')
            ->latest()
            ->get();

        return view('admin.inventories', compact('inventories'));
    }

    public function editInventoryPersonInCharge(Inventory $inventory)
    {
        $inventory->load('category');

        return view('admin.inventories-edit-pj', [
            'inventory' => $inventory,
        ]);
    }

    public function updateInventoryPersonInCharge(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'person_in_charge' => ['nullable', 'string', 'max:150'],
        ]);

        $inventory->update([
            'person_in_charge' => $validated['person_in_charge'] ?: null,
        ]);

        return redirect()->route('inventories')->with('status', 'PJ barang berhasil diperbarui.');
    }

    public function categories()
    {
        $categories = Category::withCount('inventories')
            ->latest()
            ->get();

        return view('admin.categories', compact('categories'));
    }

    public function stockTransactions()
    {
        $transactions = StockTransaction::with(['inventory', 'user'])
            ->latest()
            ->get();

        $inventoryOptions = Inventory::orderBy('name')->get();

        return view('admin.stock-transactions', compact('transactions', 'inventoryOptions'));
    }

    public function borrowings()
    {
        $borrowings = Borrowing::with(['user', 'details.inventory'])
            ->latest()
            ->get();

        return view('admin.borrowings', compact('borrowings'));
    }

    public function returns()
    {
        $returns = ReturnItem::with(['borrowing.user', 'borrowingDetail.inventory', 'confirmedBy'])
            ->latest()
            ->get();

        $borrowings = Borrowing::where('status', 'borrowed')
            ->with(['user', 'details.inventory', 'details.returns'])
            ->get();
        $returnableDetails = [];

        foreach ($borrowings as $borrowing) {
            foreach ($borrowing->details as $detail) {
                $remainingQuantity = $detail->quantity - $detail->returns->sum('quantity');

                if ($remainingQuantity > 0) {
                    $returnableDetails[] = [
                        'id' => $detail->id,
                        'label' => 'PIN-'.str_pad((string) $borrowing->id, 4, '0', STR_PAD_LEFT)
                            .' · '.($borrowing->user?->name ?? 'Pengguna')
                            .' · '.($detail->inventory?->name ?? 'Barang')
                            .' · sisa '.$remainingQuantity.' '.($detail->inventory?->unit ?? 'unit'),
                    ];
                }
            }
        }

        return view('admin.returns', compact('returns', 'returnableDetails'));
    }

    public function maintenances()
    {
        $maintenances = Maintenance::with('inventory')
            ->latest()
            ->get();

        $inventoryOptions = Inventory::where('quantity', '>', 0)
            ->orderBy('name')
            ->get();

        return view('admin.maintenances', compact('maintenances', 'inventoryOptions'));
    }

    public function reports()
    {
        $availableUnits = (int) Inventory::sum('quantity');
        $borrowedDetails = BorrowingDetail::whereHas('borrowing', function ($query) {
            $query->where('status', 'borrowed');
        })
            ->withSum('returns', 'quantity')
            ->get();
        $borrowedUnits = 0;

        foreach ($borrowedDetails as $detail) {
            $borrowedUnits += max($detail->quantity - (int) $detail->returns_sum_quantity, 0);
        }

        $maintenanceUnits = (int) Maintenance::whereIn('status', ['diperiksa', 'diperbaiki'])->sum('quantity');
        $totalStock = $availableUnits + $borrowedUnits + $maintenanceUnits;
        $categories = Category::count();
        $transactionsThisMonth = StockTransaction::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $completedBorrowings = Borrowing::where('status', 'returned')->count();
        $needRepair = Maintenance::whereIn('status', ['diperiksa', 'diperbaiki'])->count();

        $reportStatistics = [
            ['label' => 'Total barang', 'value' => (string) $totalStock, 'caption' => 'Tersebar di '.$categories.' kategori'],
            ['label' => 'Transaksi bulan ini', 'value' => (string) $transactionsThisMonth, 'caption' => 'Stok masuk dan keluar'],
            ['label' => 'Peminjaman selesai', 'value' => (string) $completedBorrowings, 'caption' => 'Total peminjaman selesai'],
            ['label' => 'Perlu perbaikan', 'value' => (string) $needRepair, 'caption' => 'Sedang ditangani'],
        ];

        $reportRows = StockTransaction::with(['inventory', 'user'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.reports', compact('reportStatistics', 'reportRows'));
    }

    public function settings()
    {
        $user = auth()->user();

        $profile = [
            'name' => $user?->name ?? '-',
            'nis' => $user?->nis ?? '-',
            'email' => $user?->email ?? '-',
            'role' => $this->roleLabel($user?->role),
            'school' => 'SMK Wikrama Bogor',
        ];

        return view('admin.settings', compact('profile'));
    }

    public function availableItems()
    {
        $items = Inventory::with('category')
            ->where('quantity', '>', 0)
            ->orderBy('name')
            ->get();

        return view('user.available-items', compact('items'));
    }

    private function roleLabel(?string $role): string
    {
        if ($role === 'admin') {
            return 'Administrator';
        }

        if ($role === 'guru_pembimbing') {
            return 'Guru Pembimbing';
        }

        if ($role === 'guru') {
            return 'Guru';
        }

        if ($role === 'siswa') {
            return 'Siswa';
        }

        return '-';
    }
}
