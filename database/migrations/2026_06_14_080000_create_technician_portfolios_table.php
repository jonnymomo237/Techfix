<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('technician_portfolios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('technician_id')->constrained('users')->onDelete('cascade');
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('media_path');
            $table->enum('media_type', ['image','video'])->default('image');
            $table->date('completion_date')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->timestamps();

            $table->index(['technician_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('technician_portfolios');
    }
};
