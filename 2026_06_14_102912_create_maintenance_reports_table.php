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
        Schema::create('maintenance_reports', function (Blueprint $table) {
            $table->id('ReportID');
            $table->foreignId('GuestID')->constrained('guests', 'GuestID')->onDelete('cascade');
            $table->foreignId('FacilityID')->constrained('facilities', 'FacilityID')->onDelete('cascade');
            $table->text('IssueDescription');
            $table->string('MaintenanceStatus')->default('Open'); // e.g., Open, In Progress, Resolved
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_reports');
    }
};
