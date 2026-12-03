<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\StockTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class StockMovementService
{
    public function record(Inventory $inventory, int $userId, string $type, int $quantity, string $description): StockTransaction
    {
        if (! \in_array($type, ['masuk', 'keluar'], true)) {
            throw new InvalidArgumentException('Jenis transaksi stok tidak valid.');
        }

        if ($quantity < 1) {
            throw new InvalidArgumentException('Jumlah transaksi stok harus lebih dari nol.');
        }

        return DB::transaction(function () use ($inventory, $userId, $type, $quantity, $description) {
            $lockedInventory = Inventory::query()
                ->lockForUpdate()
                ->findOrFail($inventory->getKey());

            $currentQuantity = (int) $lockedInventory->quantity;

            if ($type === 'keluar' && $currentQuantity < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah pengeluaran melebihi stok yang tersedia.',
                ]);
            }

            $lockedInventory->quantity = $currentQuantity + ($type === 'masuk' ? $quantity : -$quantity);
            $lockedInventory->save();

            return StockTransaction::create([
                'inventory_id' => (int) $lockedInventory->getKey(),
                'user_id' => $userId,
                'type' => $type,
                'quantity' => $quantity,
                'description' => $description,
            ]);
        });
    }
}
