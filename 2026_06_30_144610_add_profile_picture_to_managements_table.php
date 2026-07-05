<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('management', function (Blueprint $table) {
            // Menambah kolom profile_picture selepas Email
            $table->string('profile_picture')->nullable()->after('Email');
        });
    }

    public function down()
    {
        Schema::table('management', function (Blueprint $table) {
            $table->dropColumn('profile_picture');
        });
    }
};
