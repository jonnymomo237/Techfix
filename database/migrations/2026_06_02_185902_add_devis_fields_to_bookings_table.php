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
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('devis_id')->nullable()->constrained('devis')->nullOnDelete();
            $table->boolean('devis_accepted')->default(false)->comment('Track if devis has been accepted');
            $table->boolean('work_completed_by_tech')->default(false)->comment('Technician marked work completed');
            $table->boolean('work_confirmed_by_client')->default(false)->comment('Client confirmed work completion');
            $table->timestamp('work_completed_at')->nullable()->comment('When technician marked work completed');
            $table->timestamp('work_confirmed_at')->nullable()->comment('When client confirmed work completion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['devis_id']);
            $table->dropColumn(['devis_id', 'devis_accepted', 'work_completed_by_tech', 
                                'work_confirmed_by_client', 'work_completed_at', 'work_confirmed_at']);
        });
    }
};
