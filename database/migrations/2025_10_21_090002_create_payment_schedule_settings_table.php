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
        Schema::create('payment_schedule_settings', function (Blueprint $table) {
            $table->id();
            $table->decimal('initial_pay_percent', 12, 2);
            $table->unsignedBigInteger('initial_pay_period');
            $table->enum('initial_pay_period_unit', ['days','months'])->default('days');
            $table->unsignedBigInteger('initial_pay_grace_period')->default(0);
            $table->enum('initial_pay_grace_period_unit', ['days','months'])->default('days');
            $table->unsignedBigInteger('installment_period');
            $table->enum('installment_period_unit', ['months','years'])->default('months');
            $table->unsignedBigInteger('installment_grace_period')->default(0);
            $table->enum('installment_grace_period_unit', ['days','months'])->default('days');
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('area_id')->constrained('plot_areas');
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_schedule_settings');
    }
};
