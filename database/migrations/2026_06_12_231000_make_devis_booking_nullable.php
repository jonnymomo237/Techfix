<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            // Create a new table with booking_id nullable, copy data, replace
            Schema::create('devis_new', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->nullable()->constrained('bookings')->onDelete('cascade');
                $table->foreignId('technician_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
                $table->text('scope_of_work');
                $table->integer('estimated_duration_hours');
                $table->json('cost_breakdown');
                $table->decimal('total_amount', 10, 2);
                $table->text('special_conditions')->nullable();
                $table->text('notes')->nullable();
                $table->enum('status', ['pending','accepted','rejected','modified','cancelled'])->default('pending');
                $table->timestamp('accepted_at')->nullable();
                $table->timestamp('rejected_at')->nullable();
                $table->integer('modification_count')->default(0);
                $table->text('client_feedback')->nullable();
                $table->timestamps();
            });

            // Copy data from old table to new table (columns must match)
            DB::statement('INSERT INTO devis_new (id, booking_id, technician_id, client_id, scope_of_work, estimated_duration_hours, cost_breakdown, total_amount, special_conditions, notes, status, accepted_at, rejected_at, modification_count, client_feedback, created_at, updated_at) SELECT id, booking_id, technician_id, client_id, scope_of_work, estimated_duration_hours, cost_breakdown, total_amount, special_conditions, notes, status, accepted_at, rejected_at, modification_count, client_feedback, created_at, updated_at FROM devis');

            Schema::drop('devis');
            Schema::rename('devis_new', 'devis');
        } else {
            // For MySQL/Postgres, use change() (requires doctrine/dbal)
            Schema::table('devis', function (Blueprint $table) {
                $table->foreignId('booking_id')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            // Recreate original table with booking_id not nullable
            Schema::create('devis_old', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
                $table->foreignId('technician_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
                $table->text('scope_of_work');
                $table->integer('estimated_duration_hours');
                $table->json('cost_breakdown');
                $table->decimal('total_amount', 10, 2);
                $table->text('special_conditions')->nullable();
                $table->text('notes')->nullable();
                $table->enum('status', ['pending','accepted','rejected','modified','cancelled'])->default('pending');
                $table->timestamp('accepted_at')->nullable();
                $table->timestamp('rejected_at')->nullable();
                $table->integer('modification_count')->default(0);
                $table->text('client_feedback')->nullable();
                $table->timestamps();
            });

            DB::statement('INSERT INTO devis_old (id, booking_id, technician_id, client_id, scope_of_work, estimated_duration_hours, cost_breakdown, total_amount, special_conditions, notes, status, accepted_at, rejected_at, modification_count, client_feedback, created_at, updated_at) SELECT id, booking_id, technician_id, client_id, scope_of_work, estimated_duration_hours, cost_breakdown, total_amount, special_conditions, notes, status, accepted_at, rejected_at, modification_count, client_feedback, created_at, updated_at FROM devis');

            Schema::drop('devis');
            Schema::rename('devis_old', 'devis');
        } else {
            Schema::table('devis', function (Blueprint $table) {
                $table->foreignId('booking_id')->nullable(false)->change();
            });
        }
    }
};
