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
        Schema::create('contract_witnesses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title');
            $table->string('phone');
            $table->string('address');
            $table->enum('category', ['gov','local'])->default('local')->comment('gov=government side, local=land owner side');
            $table->string('ward')->nullable();
            $table->string('district')->nullable();
            $table->string('region')->nullable();
            $table->boolean('show_on_contract')->default(1);
            $table->foreignId('area_id')->nullable()->constrained('plot_areas')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contract_witnesses');
    }
};
