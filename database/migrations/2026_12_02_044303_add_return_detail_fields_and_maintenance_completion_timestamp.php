<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('returns', function (Blueprint $table) {
            $table->foreignId('borrowing_detail_id')
                ->nullable()
                ->after('borrowing_id')
                ->constrained('borrowing_details')
                ->nullOnDelete();
            $table->integer('quantity')->default(1)->after('return_date');
        });

        Schema::table('maintenances', function (Blueprint $table) {
            $table->timestamp('completed_at')->nullable()->after('maintenance_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('maintenances', function (Blueprint $table) {
            $table->dropColumn('completed_at');
        });

        Schema::table('returns', function (Blueprint $table) {
            $table->dropConstrainedForeignId('borrowing_detail_id');
            $table->dropColumn('quantity');
        });
    }
};
