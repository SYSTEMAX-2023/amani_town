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
        Schema::create('communications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('sender_id')->constrained('users');
            $t->string('subject');
            $t->longText('body_html');
            $t->enum('status', ['draft','queued','sending','sent','failed'])->default('draft');
            $t->timestamp('scheduled_at')->nullable();
            $t->unsignedInteger('total_count')->default(0);
            $t->unsignedInteger('sent_count')->default(0);
            $t->unsignedInteger('fail_count')->default(0);
            $t->timestamps();
        });

        Schema::create('communication_recipients', function (Blueprint $t) {
            $t->id();
            $t->foreignId('communication_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained('users');
            $t->string('email');
            $t->string('name')->nullable();
            $t->enum('status', ['pending','sent','failed'])->default('pending');
            $t->text('error')->nullable();
            $t->timestamp('sent_at')->nullable();
            $t->timestamps();

            $t->unique(['communication_id','email']);
            $t->index(['communication_id','status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('communication_recipients');
        Schema::dropIfExists('communications');
    }
};
