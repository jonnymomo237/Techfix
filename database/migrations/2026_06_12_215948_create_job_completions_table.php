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
        Schema::create('job_completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->foreignId('technician_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->text('technician_notes')->nullable();
            $table->text('client_notes')->nullable();
            $table->boolean('technician_confirmed')->default(false);
            $table->boolean('client_confirmed')->default(false);
            $table->timestamp('technician_confirmed_at')->nullable();
            $table->timestamp('client_confirmed_at')->nullable();
            $table->timestamp('completion_finalized_at')->nullable();
            $table->timestamps();
            $table->index('booking_id');
            $table->index('technician_confirmed');
            $table->index('client_confirmed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_completions');
    }
};
