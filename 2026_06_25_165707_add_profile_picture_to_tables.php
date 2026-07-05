<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolum pada jadual guests
        Schema::table('guests', function (Blueprint $table) {
            if (!Schema::hasColumn('guests', 'profile_picture')) {
                $table->string('profile_picture')->nullable()->after('Username');
            }
        });

        // Tambah kolum pada jadual users (untuk Admin & Management)
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'profile_picture')) {
                $table->string('profile_picture')->nullable()->after('name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->dropColumn('profile_picture');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('profile_picture');
        });
    }
};
