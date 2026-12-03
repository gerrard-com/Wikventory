<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nis', 30)->nullable()->unique()->after('id');
            $table->string('email')->nullable()->change();
        });

        DB::statement("ALTER TABLE users MODIFY role ENUM('siswa','guru','guru_pembimbing','admin') NOT NULL DEFAULT 'siswa'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin','user') NOT NULL DEFAULT 'user'");

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['nis']);
            $table->dropColumn('nis');
            $table->string('email')->nullable(false)->change();
        });
    }
};
