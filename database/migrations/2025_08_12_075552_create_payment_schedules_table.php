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
        Schema::create('payment_schedules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $t->foreignId('plot_id')->constrained('plots')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->unsignedTinyInteger('period_number'); // 1..12
            $t->date('start_date');
            $t->date('due_date');
            $t->decimal('amount', 14, 2);
            $t->decimal('amount_paid', 14, 2)->default(0);
            $t->timestamp('fully_paid_at')->nullable();
            $t->enum('status',['pending','partial','paid'])->default('pending');
            $t->timestamps();
            $t->unique(['booking_id','period_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_schedules');
    }
};
