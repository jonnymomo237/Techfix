<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'city')) {
                $table->string('city')->nullable();
            }
            if (!Schema::hasColumn('users', 'bio')) {
                $table->text('bio')->nullable();
            }
            if (!Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable();
            }
            if (!Schema::hasColumn('users', 'skills')) {
                $table->string('skills')->nullable();
            }
            if (!Schema::hasColumn('users', 'experience')) {
                $table->integer('experience')->nullable();
            }
            if (!Schema::hasColumn('users', 'is_verified')) {
                $table->boolean('is_verified')->default(false);
            }
            if (!Schema::hasColumn('users', 'is_suspended')) {
                $table->boolean('is_suspended')->default(false);
            }
            if (!Schema::hasColumn('users', 'is_blocked')) {
                $table->boolean('is_blocked')->default(false);
            }
        });

        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('icon')->default('bi-wrench');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('services')) {
            Schema::create('services', function (Blueprint $table) {
                $table->id();
                $table->foreignId('technician_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('category_id')->constrained()->onDelete('cascade');
                $table->string('title');
                $table->text('description')->nullable();
                $table->decimal('price', 10, 2);
                $table->integer('duration')->default(60);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('bookings') || !Schema::hasColumn('bookings', 'reference')) {
            if (!Schema::hasTable('bookings')) {
                Schema::create('bookings', function (Blueprint $table) {
                    $table->id();
                    $table->string('reference')->unique();
                    $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
                    $table->foreignId('technician_id')->constrained('users')->onDelete('cascade');
                    $table->foreignId('service_id')->nullable()->constrained()->onDelete('set null');
                    $table->string('service');
                    $table->timestamp('scheduled_date');
                    $table->string('address');
                    $table->text('notes')->nullable();
                    $table->decimal('total_amount', 10, 2);
                    $table->enum('status', ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'rejected'])->default('pending');
                    $table->text('rejection_reason')->nullable();
                    $table->timestamps();
                });
            } else {
                Schema::table('bookings', function (Blueprint $table) {
                    if (!Schema::hasColumn('bookings', 'reference')) {
                        $table->string('reference')->unique()->nullable();
                    }
                    if (!Schema::hasColumn('bookings', 'client_id')) {
                        $table->foreignId('client_id')->nullable()->constrained('users')->onDelete('cascade');
                    }
                    if (!Schema::hasColumn('bookings', 'technician_id')) {
                        $table->foreignId('technician_id')->nullable()->constrained('users')->onDelete('cascade');
                    }
                    if (!Schema::hasColumn('bookings', 'service_id')) {
                        $table->foreignId('service_id')->nullable()->constrained()->onDelete('set null');
                    }
                    if (!Schema::hasColumn('bookings', 'service')) {
                        $table->string('service')->nullable();
                    }
                    if (!Schema::hasColumn('bookings', 'scheduled_date')) {
                        $table->timestamp('scheduled_date')->nullable();
                    }
                    if (!Schema::hasColumn('bookings', 'address')) {
                        $table->string('address')->nullable();
                    }
                    if (!Schema::hasColumn('bookings', 'notes')) {
                        $table->text('notes')->nullable();
                    }
                    if (!Schema::hasColumn('bookings', 'total_amount')) {
                        $table->decimal('total_amount', 10, 2)->default(0);
                    }
                    if (!Schema::hasColumn('bookings', 'status')) {
                        $table->enum('status', ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'rejected'])->default('pending');
                    }
                    if (!Schema::hasColumn('bookings', 'rejection_reason')) {
                        $table->text('rejection_reason')->nullable();
                    }
                });
            }
        }

        if (!Schema::hasTable('reviews') || !Schema::hasColumn('reviews', 'booking_id')) {
            if (!Schema::hasTable('reviews')) {
                Schema::create('reviews', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('booking_id')->constrained()->onDelete('cascade');
                    $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
                    $table->foreignId('technician_id')->constrained('users')->onDelete('cascade');
                    $table->unsignedTinyInteger('rating');
                    $table->text('comment');
                    $table->boolean('is_approved')->default(true);
                    $table->timestamps();
                });
            } else {
                Schema::table('reviews', function (Blueprint $table) {
                    if (!Schema::hasColumn('reviews', 'booking_id')) {
                        $table->foreignId('booking_id')->nullable()->constrained()->onDelete('cascade');
                    }
                    if (!Schema::hasColumn('reviews', 'client_id')) {
                        $table->foreignId('client_id')->nullable()->constrained('users')->onDelete('cascade');
                    }
                    if (!Schema::hasColumn('reviews', 'technician_id')) {
                        $table->foreignId('technician_id')->nullable()->constrained('users')->onDelete('cascade');
                    }
                    if (!Schema::hasColumn('reviews', 'rating')) {
                        $table->unsignedTinyInteger('rating')->default(5);
                    }
                    if (!Schema::hasColumn('reviews', 'comment')) {
                        $table->text('comment')->nullable();
                    }
                    if (!Schema::hasColumn('reviews', 'is_approved')) {
                        $table->boolean('is_approved')->default(true);
                    }
                });
            }
        }

        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained()->onDelete('cascade');
                $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
                $table->decimal('amount', 10, 2);
                $table->decimal('commission', 10, 2)->default(0);
                $table->decimal('technician_payout', 10, 2)->default(0);
                $table->enum('status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
                $table->string('payment_method')->nullable();
                $table->string('transaction_id')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('services');
        Schema::dropIfExists('categories');
    }
};
