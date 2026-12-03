<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Inventory;
use App\Services\StockMovementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function __construct(private readonly StockMovementService $stockMovements) {}

    public function create(): View
    {
        return view('admin.inventory-form', [
            'inventory' => new Inventory,
            'categories' => Category::query()->orderBy('name')->get(),
            'isEditing' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['required', 'string', 'max:30'],
            'initial_quantity' => ['required', 'integer', 'min:0'],
            'condition_status' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'location' => ['required', 'string', 'max:100'],
            'person_in_charge' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($validated) {
            $inventory = Inventory::create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'unit' => $validated['unit'],
                'quantity' => 0,
                'condition_status' => $validated['condition_status'],
                'location' => $validated['location'],
                'person_in_charge' => $validated['person_in_charge'] ?: null,
                'description' => $validated['description'] ?: null,
            ]);

            if ($validated['initial_quantity'] > 0) {
                $this->stockMovements->record(
                    $inventory,
                    (int) Auth::id(),
                    'masuk',
                    (int) $validated['initial_quantity'],
                    'Stok awal saat barang ditambahkan.',
                );
            }
        });

        return redirect()->route('inventories')->with('status', 'Barang berhasil ditambahkan.');
    }

    public function edit(Inventory $inventory): View
    {
        return view('admin.inventory-form', [
            'inventory' => $inventory,
            'categories' => Category::query()->orderBy('name')->get(),
            'isEditing' => true,
        ]);
    }

    public function update(Request $request, Inventory $inventory): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['required', 'string', 'max:30'],
            'condition_status' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'location' => ['required', 'string', 'max:100'],
            'person_in_charge' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        $inventory->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'unit' => $validated['unit'],
            'condition_status' => $validated['condition_status'],
            'location' => $validated['location'],
            'person_in_charge' => $validated['person_in_charge'] ?: null,
            'description' => $validated['description'] ?: null,
        ]);

        return redirect()->route('inventories')->with('status', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Inventory $inventory): RedirectResponse
    {
        if (
            (int) $inventory->quantity > 0
            || $inventory->stockTransactions()->exists()
            || $inventory->borrowingDetails()->exists()
            || $inventory->maintenances()->exists()
        ) {
            return back()->withErrors([
                'inventory' => 'Barang yang masih memiliki stok atau riwayat transaksi tidak dapat dihapus.',
            ]);
        }

        $inventory->delete();

        return redirect()->route('inventories')->with('status', 'Barang berhasil dihapus.');
    }
}
