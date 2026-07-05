<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id('BookingID');
            // Link to guests table
            $table->foreignId('GuestID')->constrained('guests', 'GuestID')->onDelete('cascade');
            // Link to facilities table
            $table->foreignId('FacilityID')->constrained('facilities', 'FacilityID')->onDelete('cascade');
            $table->date('BookingDate');
            $table->time('BookingTime');
            $table->string('BookingStatus')->default('Pending'); // e.g., Pending, Approved, Rejected
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
