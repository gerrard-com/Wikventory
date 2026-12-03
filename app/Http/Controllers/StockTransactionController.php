<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Inventory;
use App\Models\Maintenance;
use App\Models\ReturnItem;
use App\Services\StockMovementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockTransactionController extends Controller
{
    public function __construct(private readonly StockMovementService $stockMovements) {}

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'inventory_id' => ['required', 'exists:inventories,id'],
            'type' => ['required', 'in:masuk,keluar'],
            'quantity' => ['required', 'integer', 'min:1'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        $inventory = Inventory::findOrFail($validated['inventory_id']);

        $this->stockMovements->record(
            $inventory,
            (int) Auth::id(),
            $validated['type'],
            (int) $validated['quantity'],
            $validated['description'],
        );

        return redirect()->route('stock-transactions')->with('status', 'Transaksi stok berhasil dicatat.');
    }

    public function handOver(Borrowing $borrowing): RedirectResponse
    {
        DB::transaction(function () use ($borrowing) {
            $lockedBorrowing = Borrowing::query()
                ->lockForUpdate()
                ->findOrFail($borrowing->id);

            if ($lockedBorrowing->status !== 'approved') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya peminjaman yang sudah disetujui yang dapat diserahkan.',
                ]);
            }

            $details = BorrowingDetail::query()
                ->where('borrowing_id', $lockedBorrowing->id)
                ->with('inventory')
                ->get();

            if ($details->isEmpty()) {
                throw ValidationException::withMessages([
                    'status' => 'Peminjaman ini tidak memiliki detail barang.',
                ]);
            }

            $code = 'PIN-'.str_pad((string) $lockedBorrowing->id, 4, '0', STR_PAD_LEFT);

            foreach ($details as $detail) {
                if (! $detail->inventory) {
                    throw ValidationException::withMessages([
                        'status' => 'Salah satu barang pada peminjaman ini sudah tidak tersedia.',
                    ]);
                }

                $this->stockMovements->record(
                    $detail->inventory,
                    (int) Auth::id(),
                    'keluar',
                    (int) $detail->quantity,
                    'Penyerahan barang untuk peminjaman '.$code.'.',
                );
            }

            $lockedBorrowing->update(['status' => 'borrowed']);
        });

        return redirect()
            ->route('borrowings.show', $borrowing)
            ->with('status', 'Barang telah diserahkan dan stok diperbarui.');
    }

    public function storeReturn(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'borrowing_detail_id' => ['required', 'exists:borrowing_details,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'return_date' => ['required', 'date', 'before_or_equal:today'],
            'condition_status' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $detailReference = BorrowingDetail::findOrFail($validated['borrowing_detail_id']);

        DB::transaction(function () use ($validated, $detailReference) {
            $borrowing = Borrowing::query()
                ->lockForUpdate()
                ->findOrFail($detailReference->borrowing_id);
            $detail = BorrowingDetail::query()
                ->where('borrowing_id', $borrowing->id)
                ->lockForUpdate()
                ->findOrFail($detailReference->id);

            if ($borrowing->status !== 'borrowed') {
                throw ValidationException::withMessages([
                    'borrowing_detail_id' => 'Pengembalian hanya dapat dicatat untuk barang yang sudah diserahkan.',
                ]);
            }

            $borrowDate = (string) $borrowing->getRawOriginal('borrow_date');

            if ($validated['return_date'] < $borrowDate) {
                throw ValidationException::withMessages([
                    'return_date' => 'Tanggal pengembalian tidak boleh sebelum tanggal peminjaman.',
                ]);
            }

            $alreadyReturned = (int) ReturnItem::query()
                ->where('borrowing_detail_id', $detail->id)
                ->sum('quantity');
            $remainingQuantity = (int) $detail->quantity - $alreadyReturned;

            if ($validated['quantity'] > $remainingQuantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah pengembalian melebihi jumlah barang yang belum dikembalikan.',
                ]);
            }

            $inventory = Inventory::findOrFail($detail->inventory_id);
            ReturnItem::create([
                'borrowing_id' => $borrowing->id,
                'borrowing_detail_id' => $detail->id,
                'return_date' => $validated['return_date'],
                'quantity' => $validated['quantity'],
                'condition_status' => $validated['condition_status'],
                'notes' => $validated['notes'] ?: null,
                'confirmed_by' => Auth::id(),
            ]);

            if ($validated['condition_status'] === 'baik') {
                $this->stockMovements->record(
                    $inventory,
                    (int) Auth::id(),
                    'masuk',
                    (int) $validated['quantity'],
                    'Pengembalian barang untuk peminjaman PIN-'.str_pad((string) $borrowing->id, 4, '0', STR_PAD_LEFT).'.',
                );
            } else {
                Maintenance::create([
                    'inventory_id' => $inventory->id,
                    'admin_id' => Auth::id(),
                    'quantity' => $validated['quantity'],
                    'description' => $validated['notes'] ?: 'Barang dikembalikan dalam kondisi '.$validated['condition_status'].'.',
                    'status' => 'diperiksa',
                    'maintenance_date' => $validated['return_date'],
                ]);
            }

            $allDetailsReturned = BorrowingDetail::query()
                ->where('borrowing_id', $borrowing->id)
                ->withSum('returns', 'quantity')
                ->get()
                ->every(fn (BorrowingDetail $borrowingDetail) => (int) $borrowingDetail->returns_sum_quantity >= $borrowingDetail->quantity);

            if ($allDetailsReturned) {
                $borrowing->update(['status' => 'returned']);
            }
        });

        return redirect()->route('returns')->with('status', 'Pengembalian berhasil dicatat.');
    }

    public function storeMaintenance(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'inventory_id' => ['required', 'exists:inventories,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'description' => ['required', 'string', 'max:2000'],
            'maintenance_date' => ['required', 'date', 'before_or_equal:today'],
        ]);

        DB::transaction(function () use ($validated) {
            $inventory = Inventory::findOrFail($validated['inventory_id']);
            $this->stockMovements->record(
                $inventory,
                (int) Auth::id(),
                'keluar',
                (int) $validated['quantity'],
                'Barang masuk maintenance: '.$validated['description'],
            );

            Maintenance::create([
                'inventory_id' => $inventory->id,
                'admin_id' => Auth::id(),
                'quantity' => $validated['quantity'],
                'description' => $validated['description'],
                'status' => 'diperiksa',
                'maintenance_date' => $validated['maintenance_date'],
            ]);
        });

        return redirect()->route('maintenances')->with('status', 'Catatan maintenance berhasil ditambahkan.');
    }

    public function updateMaintenance(Request $request, Maintenance $maintenance): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:diperbaiki,selesai'],
            'repair_action' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($validated, $maintenance) {
            $lockedMaintenance = Maintenance::query()
                ->lockForUpdate()
                ->findOrFail($maintenance->id);

            $allowedNextStatuses = match ($lockedMaintenance->status) {
                'diperiksa' => ['diperbaiki', 'selesai'],
                'diperbaiki' => ['selesai'],
                default => [],
            };

            if (! \in_array($validated['status'], $allowedNextStatuses, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Status maintenance tidak dapat diubah ke tahap tersebut.',
                ]);
            }

            if ($validated['status'] === 'selesai') {
                $this->stockMovements->record(
                    $lockedMaintenance->inventory()->firstOrFail(),
                    (int) Auth::id(),
                    'masuk',
                    (int) $lockedMaintenance->quantity,
                    'Barang kembali tersedia setelah maintenance.',
                );
            }

            $lockedMaintenance->update([
                'status' => $validated['status'],
                'repair_action' => $validated['repair_action'],
                'completed_at' => $validated['status'] === 'selesai' ? now() : null,
            ]);
        });

        return redirect()->route('maintenances')->with('status', 'Status maintenance berhasil diperbarui.');
    }
}
