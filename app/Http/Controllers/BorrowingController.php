<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Inventory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BorrowingController extends Controller
{
    /**
     * Daftar peminjaman milik siswa yang login.
     */
    public function myBorrowings()
    {
        $borrowings = Borrowing::where('user_id', Auth::id())
            ->with('details.inventory')
            ->latest()
            ->get()
            ->map(function (Borrowing $borrowing) {
                $items = $borrowing->details
                    ->map(fn ($detail) => ($detail->inventory?->name ?? 'Barang').' · '.$detail->quantity)
                    ->join(', ');

                return [
                    'id' => $borrowing->id,
                    'code' => 'PIN-'.str_pad((string) $borrowing->id, 4, '0', STR_PAD_LEFT),
                    'item' => $items !== '' ? $items : '-',
                    'borrow_date' => optional($borrowing->borrow_date)->format('d M Y') ?? '-',
                    'return_date' => optional($borrowing->return_date)->format('d M Y') ?? '-',
                    'purpose' => $borrowing->purpose ?? '-',
                    'status' => $this->borrowingStatusLabel($borrowing->status),
                    'status_class' => $this->borrowingStatusClass($borrowing->status),
                    'status_raw' => $borrowing->status,
                    'rejection_reason' => $borrowing->rejection_reason,
                ];
            })
            ->all();

        $availableItems = Inventory::query()
            ->with('category')
            ->where('quantity', '>', 0)
            ->orderBy('name')
            ->get()
            ->map(fn (Inventory $inventory) => [
                'id' => $inventory->id,
                'name' => $inventory->name,
                'category' => $inventory->category?->name ?? '-',
                'quantity' => $inventory->quantity,
                'unit' => $inventory->unit,
            ])
            ->all();

        return view('user.peminjaman', compact('borrowings', 'availableItems'));
    }

    public function show(Borrowing $borrowing): View
    {
        $borrowing->load(['user', 'details.inventory']);

        return view('admin.borrowings-show', [
            'borrowing' => $borrowing,
            'statusLabel' => $this->borrowingStatusLabel($borrowing->status),
            'statusClass' => $this->borrowingStatusClass($borrowing->status),
        ]);
    }

    /**
     * Siswa mengajukan peminjaman barang.
     */
    public function store(Request $request)
    {
        $validated = $this->validateBorrowing($request);

        $user = Auth::user();

        DB::transaction(function () use ($validated, $user) {
            $borrowing = Borrowing::create([
                'user_id' => $user->id,
                'borrow_date' => $validated['borrow_date'],
                'return_date' => $validated['return_date'],
                'purpose' => $validated['purpose'],
                'status' => 'pending',
                'approved_by' => null,
            ]);

            foreach ($validated['inventory_ids'] as $index => $inventoryId) {
                BorrowingDetail::create([
                    'borrowing_id' => $borrowing->id,
                    'inventory_id' => $inventoryId,
                    'quantity' => $validated['quantities'][$index],
                ]);
            }
        });

        return redirect()
            ->route('user.borrowings')
            ->with('status', 'Pengajuan peminjaman berhasil dikirim. Menunggu persetujuan admin.');
    }

    /**
     * Form edit peminjaman (hanya milik sendiri dan status pending).
     */
    public function edit(Borrowing $borrowing)
    {
        $this->authorizeOwnerPending($borrowing);

        $borrowing->load('details.inventory');

        $availableItems = Inventory::query()
            ->with('category')
            ->where('quantity', '>', 0)
            ->orderBy('name')
            ->get()
            ->map(fn (Inventory $inventory) => [
                'id' => $inventory->id,
                'name' => $inventory->name,
                'category' => $inventory->category?->name ?? '-',
                'quantity' => $inventory->quantity,
                'unit' => $inventory->unit,
            ])
            ->all();

        $selectedDetails = $borrowing->details->map(fn ($d) => [
            'inventory_id' => $d->inventory_id,
            'quantity' => $d->quantity,
        ])->values()->all();

        return view('user.peminjaman-edit', compact('borrowing', 'availableItems', 'selectedDetails'));
    }

    /**
     * Update peminjaman (hanya milik sendiri dan status pending).
     */
    public function update(Request $request, Borrowing $borrowing)
    {
        $this->authorizeOwnerPending($borrowing);

        $validated = $this->validateBorrowing($request);

        DB::transaction(function () use ($validated, $borrowing) {
            $borrowing->update([
                'borrow_date' => $validated['borrow_date'],
                'return_date' => $validated['return_date'],
                'purpose' => $validated['purpose'],
            ]);

            $borrowing->details()->delete();

            foreach ($validated['inventory_ids'] as $index => $inventoryId) {
                BorrowingDetail::create([
                    'borrowing_id' => $borrowing->id,
                    'inventory_id' => $inventoryId,
                    'quantity' => $validated['quantities'][$index],
                ]);
            }
        });

        return redirect()
            ->route('user.borrowings')
            ->with('status', 'Peminjaman berhasil diperbarui.');
    }

    /**
     * Batalkan/hapus peminjaman (hanya milik sendiri dan status pending).
     */
    public function destroy(Borrowing $borrowing)
    {
        $this->authorizeOwnerPending($borrowing);

        $borrowing->delete();

        return redirect()
            ->route('user.borrowings')
            ->with('status', 'Peminjaman berhasil dibatalkan.');
    }

    /**
     * Admin menghapus peminjaman.
     */
    public function adminDestroy(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->withErrors([
                'status' => 'Peminjaman yang sudah diproses tidak dapat dihapus.',
            ]);
        }

        $borrowing->delete();

        return back()->with('status', 'Peminjaman berhasil dihapus.');
    }

    /**
     * Admin/guru menyetujui pengajuan peminjaman.
     */
    public function approve(Request $request, Borrowing $borrowing): RedirectResponse
    {
        if ($borrowing->status !== 'pending') {
            return back()->withErrors(['status' => 'Peminjaman tidak dalam status menunggu.']);
        }

        $borrowing->update([
            'status' => 'approved',
            'rejection_reason' => null,
            'approved_by' => Auth::id(),
        ]);

        return redirect()
            ->route('borrowings')
            ->with('status', 'Peminjaman disetujui.');
    }

    /**
     * Admin/guru menolak pengajuan peminjaman.
     */
    public function reject(Request $request, Borrowing $borrowing): RedirectResponse
    {
        if ($borrowing->status !== 'pending') {
            return back()->withErrors(['status' => 'Peminjaman tidak dalam status menunggu.']);
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ], [
            'rejection_reason.required' => 'Catatan penolakan wajib diisi.',
            'rejection_reason.max' => 'Catatan penolakan maksimal 1000 karakter.',
        ]);

        $borrowing->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return redirect()
            ->route('borrowings')
            ->with('status', 'Peminjaman ditolak dan catatan telah disimpan.');
    }

    private function validateBorrowing(Request $request): array
    {
        $validated = $request->validate([
            'inventory_ids' => ['required', 'array', 'min:1'],
            'inventory_ids.*' => ['required', 'exists:inventories,id'],
            'quantities' => ['required', 'array', 'min:1'],
            'quantities.*' => ['required', 'integer', 'min:1'],
            'borrow_date' => ['required', 'date', 'after_or_equal:today'],
            'return_date' => ['required', 'date', 'after_or_equal:borrow_date'],
            'purpose' => ['required', 'string', 'max:500'],
        ]);

        foreach ($validated['inventory_ids'] as $index => $inventoryId) {
            $inventory = Inventory::find($inventoryId);
            $quantity = (int) ($validated['quantities'][$index] ?? 0);

            if (! $inventory || $inventory->quantity < $quantity) {
                throw ValidationException::withMessages([
                    'stok' => 'Stok '.($inventory?->name ?? 'barang').' tidak mencukupi.',
                ]);
            }
        }

        return $validated;
    }

    private function authorizeOwnerPending(Borrowing $borrowing): void
    {
        if ($borrowing->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengakses peminjaman ini.');
        }

        if ($borrowing->status !== 'pending') {
            abort(403, 'Hanya peminjaman berstatus menunggu yang dapat diubah/dibatalkan.');
        }
    }

    private function borrowingStatusLabel(?string $status): string
    {
        return match ($status) {
            'pending' => 'Menunggu',
            'approved' => 'Disetujui',
            'borrowed' => 'Dipinjam',
            'returned' => 'Selesai',
            'rejected' => 'Ditolak',
            default => ucfirst((string) $status),
        };
    }

    private function borrowingStatusClass(?string $status): string
    {
        return match ($status) {
            'pending' => 'status-warning',
            'approved' => 'status-info',
            'borrowed' => 'status-primary',
            'returned' => 'status-success',
            'rejected' => 'status-danger',
            default => 'status-muted',
        };
    }
}
