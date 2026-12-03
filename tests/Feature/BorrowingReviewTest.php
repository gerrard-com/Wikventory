<?php

namespace Tests\Feature;

use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowingReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_review_page_and_approve_pending_borrowing(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'siswa']);
        $borrowing = $this->createBorrowing($student);

        $this->actingAs($admin)
            ->get(route('borrowings.show', $borrowing))
            ->assertOk()
            ->assertSee($student->name)
            ->assertSee('10 Dec 2026')
            ->assertSee('Setujui peminjaman');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Peminjaman bulan ini')
            ->assertSee(route('borrowings.show', $borrowing));

        $this->post(route('borrowings.approve', $borrowing))
            ->assertRedirect(route('borrowings'));

        $this->assertDatabaseHas('borrowings', [
            'id' => $borrowing->id,
            'status' => 'approved',
            'approved_by' => $admin->id,
        ]);

        $this->actingAs($student)
            ->get(route('user.borrowings'))
            ->assertOk()
            ->assertSee('10 Dec 2026')
            ->assertSee('12 Dec 2026')
            ->assertSee('Disetujui');
    }

    public function test_rejection_requires_and_shows_a_reason_to_the_student(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'siswa']);
        $borrowing = $this->createBorrowing($student);

        $this->actingAs($admin)
            ->from(route('borrowings.show', $borrowing))
            ->post(route('borrowings.reject', $borrowing))
            ->assertRedirect(route('borrowings.show', $borrowing))
            ->assertSessionHasErrors('rejection_reason');

        $this->assertDatabaseHas('borrowings', [
            'id' => $borrowing->id,
            'status' => 'pending',
        ]);

        $reason = 'Barang sedang digunakan untuk kegiatan sekolah.';

        $this->post(route('borrowings.reject', $borrowing), [
            'rejection_reason' => $reason,
        ])->assertRedirect(route('borrowings'));

        $this->assertDatabaseHas('borrowings', [
            'id' => $borrowing->id,
            'status' => 'rejected',
            'rejection_reason' => $reason,
        ]);

        $this->actingAs($student)
            ->get(route('user.borrowings'))
            ->assertOk()
            ->assertSee($reason);

        $this->get(route('home'))
            ->assertRedirect(route('user.borrowings'));
    }

    public function test_dashboard_counts_borrowed_units_and_localizes_borrowing_statuses(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'siswa']);
        $inventory = $this->createInventory(quantity: 5);
        $borrowed = $this->createBorrowing($student, 'borrowed');
        BorrowingDetail::create([
            'borrowing_id' => $borrowed->id,
            'inventory_id' => $inventory->id,
            'quantity' => 3,
        ]);
        $this->createBorrowing($student, 'approved');

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertSeeText('Disetujui')
            ->assertViewHas('statistics', function (array $statistics): bool {
                return collect($statistics)->contains(fn (array $statistic) => $statistic['label'] === 'Sedang dipinjam' && $statistic['value'] === '3')
                    && collect($statistics)->contains(fn (array $statistic) => $statistic['label'] === 'Barang tersedia' && $statistic['value'] === '5');
            });
    }

    public function test_stock_in_transactions_are_reported_with_correct_type_date_and_quantity(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $inventory = $this->createInventory(quantity: 8);
        StockTransaction::create([
            'inventory_id' => $inventory->id,
            'user_id' => $admin->id,
            'type' => 'masuk',
            'quantity' => 4,
            'description' => 'Penambahan stok',
        ]);
        $this->createBorrowing(User::factory()->create(), 'returned');

        $this->actingAs($admin)
            ->get(route('stock-transactions'))
            ->assertOk()
            ->assertViewHas('transactions', function (array $transactions): bool {
                return count($transactions) === 1
                    && $transactions[0]['type'] === 'Masuk'
                    && $transactions[0]['date'] === now()->format('d M Y');
            });

        $this->get(route('reports'))
            ->assertOk()
            ->assertViewHas('reportStatistics', function (array $statistics): bool {
                return collect($statistics)->contains(fn (array $statistic) => $statistic['label'] === 'Peminjaman selesai' && $statistic['value'] === '1');
            })
            ->assertViewHas('reportRows', function (array $rows): bool {
                return count($rows) === 1
                    && $rows[0]['activity'] === 'Stok masuk'
                    && $rows[0]['quantity'] === '+4';
            });
    }

    private function createBorrowing(User $student, string $status = 'pending'): Borrowing
    {
        return Borrowing::create([
            'user_id' => $student->id,
            'borrow_date' => '2026-12-10',
            'return_date' => '2026-12-12',
            'purpose' => 'Kegiatan kelas',
            'status' => $status,
        ]);
    }

    private function createInventory(int $quantity): Inventory
    {
        $category = Category::create([
            'name' => 'Basket',
            'type' => 'ekstrakurikuler',
        ]);

        return Inventory::create([
            'category_id' => $category->id,
            'name' => 'Bola basket',
            'unit' => 'unit',
            'quantity' => $quantity,
            'condition_status' => 'baik',
            'location' => 'Gudang',
        ]);
    }
}
