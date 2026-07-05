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
    Schema::create('facilities', function (Blueprint $table) {
        $table->id('FacilityID');
        $table->string('FacilityName');
        $table->string('FacilityStatus')->default('Available'); // e.g., Available, Maintenance, Closed
        $table->string('Location');
        $table->integer('Capacity');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};
