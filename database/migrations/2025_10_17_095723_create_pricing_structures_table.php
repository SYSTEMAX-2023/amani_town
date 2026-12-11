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
        Schema::create('pricing_structures', function (Blueprint $table) {
            $table->id();
            $table->decimal('sqm_price', 12, 2);
            $table->string('currency', 3)->default('TZS');
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('area_id')->constrained('plot_areas');
            $table->foreignId('category_id')->constrained('plot_categories');
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->unique(['area_id','category_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricing_structures');
    }
};
