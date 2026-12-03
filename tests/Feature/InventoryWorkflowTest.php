<?php

namespace Tests\Feature;

use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Maintenance;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_inventory_creation_records_initial_stock_and_rejects_an_overdraw(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = $this->createCategory();

        $this->actingAs($admin)
            ->post(route('inventories.store'), [
                'category_id' => $category->id,
                'name' => 'Bola latihan',
                'unit' => 'unit',
                'initial_quantity' => 4,
                'condition_status' => 'baik',
                'location' => 'Gudang',
                'description' => 'Bola untuk latihan.',
            ])
            ->assertRedirect(route('inventories'));

        $inventory = Inventory::query()->where('name', 'Bola latihan')->firstOrFail();
        $this->assertSame(4, $inventory->quantity);
        $this->assertDatabaseHas('stock_transactions', [
            'inventory_id' => $inventory->id,
            'user_id' => $admin->id,
            'type' => 'masuk',
            'quantity' => 4,
        ]);

        $this->post(route('stock-transactions.store'), [
            'inventory_id' => $inventory->id,
            'type' => 'keluar',
            'quantity' => 5,
            'description' => 'Pengeluaran uji',
        ])->assertSessionHasErrors('quantity');

        $this->assertSame(4, $inventory->fresh()->quantity);
        $this->assertSame(1, StockTransaction::query()->count());
    }

    public function test_handover_and_good_return_keep_borrowing_and_stock_in_sync(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'siswa']);
        $inventory = $this->createInventory(quantity: 5);
        $borrowing = $this->createBorrowing($student, 'approved');
        $detail = BorrowingDetail::create([
            'borrowing_id' => $borrowing->id,
            'inventory_id' => $inventory->id,
            'quantity' => 2,
        ]);

        $this->actingAs($admin)
            ->post(route('borrowings.handover', $borrowing))
            ->assertRedirect(route('borrowings.show', $borrowing));

        $this->assertSame('borrowed', $borrowing->fresh()->status);
        $this->assertSame(3, $inventory->fresh()->quantity);
        $this->assertDatabaseHas('stock_transactions', [
            'inventory_id' => $inventory->id,
            'type' => 'keluar',
            'quantity' => 2,
        ]);

        $this->post(route('returns.store'), [
            'borrowing_detail_id' => $detail->id,
            'quantity' => 3,
            'return_date' => now()->toDateString(),
            'condition_status' => 'baik',
        ])->assertSessionHasErrors('quantity');
        $this->assertSame(3, $inventory->fresh()->quantity);

        $this->post(route('returns.store'), [
            'borrowing_detail_id' => $detail->id,
            'quantity' => 2,
            'return_date' => now()->toDateString(),
            'condition_status' => 'baik',
            'notes' => 'Barang lengkap.',
        ])->assertRedirect(route('returns'));

        $this->assertSame('returned', $borrowing->fresh()->status);
        $this->assertSame(5, $inventory->fresh()->quantity);
        $this->assertDatabaseHas('returns', [
            'borrowing_detail_id' => $detail->id,
            'quantity' => 2,
            'condition_status' => 'baik',
            'confirmed_by' => $admin->id,
        ]);
        $this->assertSame(2, StockTransaction::query()->count());
    }

    public function test_handover_rolls_back_all_stock_changes_when_one_item_is_unavailable(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'siswa']);
        $availableInventory = $this->createInventory(quantity: 5);
        $lowStockInventory = $this->createInventory(quantity: 1);
        $borrowing = $this->createBorrowing($student, 'approved');

        BorrowingDetail::create([
            'borrowing_id' => $borrowing->id,
            'inventory_id' => $availableInventory->id,
            'quantity' => 2,
        ]);
        BorrowingDetail::create([
            'borrowing_id' => $borrowing->id,
            'inventory_id' => $lowStockInventory->id,
            'quantity' => 2,
        ]);

        $this->actingAs($admin)
            ->from(route('borrowings.show', $borrowing))
            ->post(route('borrowings.handover', $borrowing))
            ->assertRedirect(route('borrowings.show', $borrowing))
            ->assertSessionHasErrors('quantity');

        $this->assertSame('approved', $borrowing->fresh()->status);
        $this->assertSame(5, $availableInventory->fresh()->quantity);
        $this->assertSame(1, $lowStockInventory->fresh()->quantity);
        $this->assertSame(0, StockTransaction::query()->count());
    }

    public function test_damaged_return_creates_maintenance_and_restocking_happens_once_on_completion(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'siswa']);
        $inventory = $this->createInventory(quantity: 3);
        $borrowing = $this->createBorrowing($student, 'borrowed');
        $detail = BorrowingDetail::create([
            'borrowing_id' => $borrowing->id,
            'inventory_id' => $inventory->id,
            'quantity' => 1,
        ]);

        $this->actingAs($admin)
            ->post(route('returns.store'), [
                'borrowing_detail_id' => $detail->id,
                'quantity' => 1,
                'return_date' => now()->toDateString(),
                'condition_status' => 'rusak_ringan',
                'notes' => 'Pengunci longgar.',
            ])
            ->assertRedirect(route('returns'));

        $maintenance = Maintenance::query()->firstOrFail();
        $this->assertSame('returned', $borrowing->fresh()->status);
        $this->assertSame(3, $inventory->fresh()->quantity);
        $this->assertSame('diperiksa', $maintenance->status);

        $this->patch(route('maintenances.update', $maintenance), [
            'status' => 'diperbaiki',
            'repair_action' => 'Pengunci diperiksa.',
        ])->assertRedirect(route('maintenances'));

        $this->patch(route('maintenances.update', $maintenance), [
            'status' => 'selesai',
            'repair_action' => 'Pengunci dikencangkan.',
        ])->assertRedirect(route('maintenances'));

        $this->assertSame(4, $inventory->fresh()->quantity);
        $this->assertNotNull($maintenance->fresh()->completed_at);

        $this->patch(route('maintenances.update', $maintenance), [
            'status' => 'selesai',
            'repair_action' => 'Pengulangan.',
        ])->assertSessionHasErrors('status');

        $this->assertSame(4, $inventory->fresh()->quantity);
        $this->assertSame(1, StockTransaction::query()->count());
    }

    public function test_manual_maintenance_removes_stock_until_work_is_completed(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $inventory = $this->createInventory(quantity: 5);

        $this->actingAs($admin)
            ->post(route('maintenances.store'), [
                'inventory_id' => $inventory->id,
                'quantity' => 2,
                'description' => 'Perlu pemeriksaan rutin.',
                'maintenance_date' => now()->toDateString(),
            ])
            ->assertRedirect(route('maintenances'));

        $maintenance = Maintenance::query()->firstOrFail();
        $this->assertSame(3, $inventory->fresh()->quantity);

        $this->patch(route('maintenances.update', $maintenance), [
            'status' => 'selesai',
            'repair_action' => 'Pemeriksaan selesai.',
        ])->assertRedirect(route('maintenances'));

        $this->assertSame(5, $inventory->fresh()->quantity);
        $this->assertSame(2, StockTransaction::query()->count());
    }

    public function test_category_cannot_be_deleted_while_inventory_uses_it(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->post(route('categories.store'), [
                'name' => 'Olahraga',
                'type' => 'Olahraga',
                'description' => 'Peralatan olahraga.',
            ])
            ->assertRedirect(route('categories'));

        $category = Category::query()->where('name', 'Olahraga')->firstOrFail();
        $this->put(route('categories.update', $category), [
            'name' => 'Olahraga sekolah',
            'type' => 'Olahraga',
            'description' => 'Peralatan kegiatan olahraga.',
        ])->assertRedirect(route('categories'));

        $category->refresh();
        $this->assertSame('Olahraga sekolah', $category->name);
        $this->createInventory($category, quantity: 0);

        $this->delete(route('categories.destroy', $category))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    private function createCategory(): Category
    {
        return Category::create([
            'name' => 'Olahraga',
            'type' => 'Olahraga',
            'description' => 'Peralatan olahraga.',
        ]);
    }

    private function createInventory(?Category $category = null, int $quantity = 0): Inventory
    {
        $category ??= $this->createCategory();

        return Inventory::create([
            'category_id' => $category->id,
            'name' => 'Bola latihan',
            'unit' => 'unit',
            'quantity' => $quantity,
            'condition_status' => 'baik',
            'location' => 'Gudang',
        ]);
    }

    private function createBorrowing(User $student, string $status): Borrowing
    {
        return Borrowing::create([
            'user_id' => $student->id,
            'borrow_date' => now()->toDateString(),
            'return_date' => now()->addDay()->toDateString(),
            'purpose' => 'Kegiatan kelas',
            'status' => $status,
        ]);
    }
}
