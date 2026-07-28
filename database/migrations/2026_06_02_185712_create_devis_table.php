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
        Schema::create('devis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->foreignId('technician_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            
            // Quote content
            $table->text('scope_of_work'); // Description of work to be done
            $table->integer('estimated_duration_hours'); // Estimated time in hours
            $table->json('cost_breakdown'); // JSON: {labor, materials, transport, other, total}
            $table->decimal('total_amount', 10, 2); // Total amount in XAF
            $table->text('special_conditions')->nullable(); // Terms, warranty, payment terms
            $table->text('notes')->nullable(); // Additional notes from technician
            
            // Status & tracking
            $table->enum('status', ['pending', 'accepted', 'rejected', 'modified', 'cancelled'])->default('pending');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            
            // Client modifications/negotiations
            $table->integer('modification_count')->default(0);
            $table->text('client_feedback')->nullable();
            
            // Timestamps
            $table->timestamps();
            
            // Indexes
            $table->index(['booking_id', 'status']);
            $table->index(['technician_id', 'status']);
            $table->index(['client_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devis');
    }
};
