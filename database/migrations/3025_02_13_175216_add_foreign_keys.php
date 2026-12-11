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
        /** DEFINE FOREIGN KEYS FOR ALL TABLES **/

        //users
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->constrained('roles');
        });

        //plot_areas
        Schema::table('plot_areas', function (Blueprint $table) {
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
        });

        //plots
        Schema::table('plots', function (Blueprint $table) {
            $table->foreignId('area_id')->constrained('plot_areas');
            //$table->foreignId('category_id')->constrained('plot_categories');
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('update_by')->nullable()->constrained('users');
        });

        //bookings
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('plot_id')->constrained('plots');
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
        });

        //payment_discounts
        Schema::table('payment_discounts', static function (Blueprint $table) {
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users');
        });

        //due_extensions
        Schema::table('due_extensions', static function (Blueprint $table) {
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->cascadeOnDelete();
        });

        //booking_charges
        Schema::table('booking_charges', function (Blueprint $table) {
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
