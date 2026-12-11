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
        Schema::create('communication_attachments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('communication_id')->constrained()->cascadeOnDelete();
            $t->string('original_name');
            $t->string('stored_path');
            $t->unsignedBigInteger('size');
            $t->string('mime')->nullable();
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('communication_attachments');
    }
};
