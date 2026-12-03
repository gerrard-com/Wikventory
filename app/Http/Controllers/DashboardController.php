<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Inventory;
use App\Models\Maintenance;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (! \in_array(auth()->user()?->role, ['admin', 'guru_pembimbing', 'guru'], true)) {
            return redirect()->route('user.borrowings');
        }

        $availableUnits = (int) Inventory::sum('quantity');
        $inventoryTypes = Inventory::count();
        $borrowedUnits = (int) BorrowingDetail::query()
            ->whereHas('borrowing', fn (Builder $query) => $query->where('status', 'borrowed'))
            ->withSum('returns', 'quantity')
            ->get()
            ->sum(fn (BorrowingDetail $detail) => max($detail->quantity - (int) $detail->returns_sum_quantity, 0));
        $maintenanceUnits = (int) Maintenance::whereIn('status', ['diperiksa', 'diperbaiki'])->sum('quantity');
        $totalStock = $availableUnits + $borrowedUnits + $maintenanceUnits;
        $monthlyBorrowings = Borrowing::query()
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        $statistics = [
            ['label' => 'Total stok barang', 'value' => (string) $totalStock, 'caption' => $inventoryTypes.' jenis barang terdaftar'],
            ['label' => 'Barang tersedia', 'value' => (string) $availableUnits, 'caption' => 'Siap untuk dipinjam'],
            ['label' => 'Sedang dipinjam', 'value' => (string) $borrowedUnits, 'caption' => 'Peminjaman aktif'],
            ['label' => 'Dalam maintenance', 'value' => (string) $maintenanceUnits, 'caption' => 'Unit dalam perbaikan'],
            ['label' => 'Peminjaman bulan ini', 'value' => (string) $monthlyBorrowings, 'caption' => 'Pengajuan masuk bulan ini'],
        ];

        $recentMonths = collect(range(5, 0))->map(function (int $monthsAgo) {
            return now()->startOfMonth()->subMonths($monthsAgo);
        });

        $activityCounts = Borrowing::query()
            ->where('created_at', '>=', $recentMonths->first()->copy()->startOfMonth())
            ->get()
            ->groupBy(fn (Borrowing $borrowing) => $borrowing->created_at?->format('Y-m'));

        $borrowingActivity = $recentMonths->map(function ($month) use ($activityCounts) {
            $count = $activityCounts->get($month->format('Y-m'), collect())->count();

            return [
                'label' => $month->translatedFormat('M'),
                'count' => $count,
            ];
        })->all();

        $good = (int) Inventory::where('condition_status', 'baik')->sum('quantity');
        $minor = (int) Inventory::where('condition_status', 'rusak_ringan')->sum('quantity');
        $major = (int) Inventory::where('condition_status', 'rusak_berat')->sum('quantity');

        $inventoryConditions = [
            ['label' => 'Baik', 'count' => $good.' unit', 'class' => 'condition-good'],
            ['label' => 'Rusak ringan', 'count' => $minor.' unit', 'class' => 'condition-minor'],
            ['label' => 'Rusak berat', 'count' => $major.' unit', 'class' => 'condition-major'],
        ];

        $recentRequests = Borrowing::query()
            ->with(['user', 'details.inventory'])
            ->latest()
            ->limit(5)
            ->get()
            ->map(function (Borrowing $borrowing) {
                $items = $borrowing->details
                    ->map(fn ($detail) => ($detail->inventory?->name ?? 'Barang').' · '.$detail->quantity)
                    ->join(', ');

                return [
                    'id' => 'PIN-'.str_pad((string) $borrowing->id, 4, '0', STR_PAD_LEFT),
                    'borrowing_id' => $borrowing->id,
                    'borrower' => $borrowing->user?->name ?? '-',
                    'item' => $items !== '' ? $items : '-',
                    'dates' => optional($borrowing->borrow_date)->format('d M Y').' – '.optional($borrowing->return_date)->format('d M Y'),
                    'status' => match ($borrowing->status) {
                        'pending' => 'Menunggu',
                        'approved' => 'Disetujui',
                        'borrowed' => 'Dipinjam',
                        'returned' => 'Selesai',
                        'rejected' => 'Ditolak',
                        default => ucfirst((string) $borrowing->status),
                    },
                ];
            })
            ->all();

        $recentActivity = Borrowing::query()
            ->with(['user', 'details.inventory'])
            ->latest()
            ->limit(5)
            ->get()
            ->map(function (Borrowing $borrowing) {
                $item = $borrowing->details->first()?->inventory?->name ?? 'barang';

                return [
                    'date' => optional($borrowing->created_at)->format('d M, H.i') ?? '-',
                    'description' => ($borrowing->user?->name ?? 'Pengguna').' mengajukan peminjaman '.$item.'.',
                ];
            })
            ->all();

        return view('admin.dashboard', compact(
            'statistics',
            'borrowingActivity',
            'inventoryConditions',
            'recentRequests',
            'recentActivity'
        ));
    }
}
