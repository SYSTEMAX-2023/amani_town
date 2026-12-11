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
        Schema::create('modules', static function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });


        Schema::create('sub_modules', static function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->unique(['module_id','slug']);
        });


        Schema::create('permissions', static function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('action');
            $table->string('slug')->unique();
            $table->timestamps();
            $table->foreignId('module_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('sub_module_id')->nullable()->constrained('sub_modules')->cascadeOnDelete();
            $table->index(['module_id','sub_module_id']);
        });


        Schema::create('roles', static function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('type', ['system', 'custom'])->default('custom');
            $table->timestamps();
        });


        Schema::create('role_permission', static function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $table->unique(['role_id','permission_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_permission');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('sub_modules');
        Schema::dropIfExists('modules');
    }
};
