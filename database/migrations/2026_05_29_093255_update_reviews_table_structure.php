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
        Schema::table('reviews', function (Blueprint $table) {
            // Add missing columns
            if (!Schema::hasColumn('reviews', 'booking_id')) {
                $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('reviews', 'client_id')) {
                $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('reviews', 'technician_id')) {
                $table->foreignId('technician_id')->constrained('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('reviews', 'rating')) {
                $table->integer('rating');
            }
            if (!Schema::hasColumn('reviews', 'comment')) {
                $table->text('comment');
            }
            if (!Schema::hasColumn('reviews', 'is_approved')) {
                $table->boolean('is_approved')->default(false);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['booking_id']);
            $table->dropForeignKeyIfExists(['client_id']);
            $table->dropForeignKeyIfExists(['technician_id']);
            $table->dropColumnIfExists(['booking_id', 'client_id', 'technician_id', 'rating', 'comment', 'is_approved']);
        });
    }
};
