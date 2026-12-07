<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_persona_unlock_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learner_id')->constrained('users')->cascadeOnDelete();
            $table->string('persona_slug');
            $table->string('entitlement_key')->nullable()->unique();
            $table->string('paystack_reference')->nullable()->unique();
            $table->text('checkout_url')->nullable();
            $table->unsignedBigInteger('amount_kobo');
            $table->string('status')->default('pending');
            $table->json('meta')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->index(['learner_id', 'persona_slug', 'status']);
        });

        Schema::create('ai_practice_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('persona_slug');
            $table->string('speaker');
            $table->text('body');
            $table->timestamps();
            $table->index(['user_id', 'persona_slug', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_practice_messages');
        Schema::dropIfExists('ai_persona_unlock_payments');
    }
};
