<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Taruh file ini di: database/migrations/
// Nama file contoh: 2026_02_26_000001_add_role_and_is_active_to_users_table.php

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Role: 'admin' atau 'user' (default user biasa)
            $table->string('role')->default('user')->after('email');

            // Is active: false = akun diblokir
            $table->boolean('is_active')->default(true)->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active']);
        });
    }
};
