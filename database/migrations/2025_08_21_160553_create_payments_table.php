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
        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->string('reference')->unique();
            $t->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $t->foreignId('plot_id')->constrained('plots')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->decimal('amount', 14, 2)->nullable();
            $t->string('currency')->default('TZS');
            $t->date('paid_at');
            $t->foreignId('pay_account')->nullable()->constrained('payment_accounts')->cascadeOnDelete();
            $t->longText('attachment')->nullable();
            $t->enum('status', ['pending','approved','rejected'])->default('pending');
            $t->longText('description')->nullable();
            $t->timestamps();
            $t->foreignId('created_by')->nullable()->constrained('users')->cascadeOnDelete();
            $t->foreignId('updated_by')->nullable()->constrained('users')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
