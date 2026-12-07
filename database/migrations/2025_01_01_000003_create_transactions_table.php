<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('type'); // topup | message_spend | message_earning | withdrawal | withdrawal_refund
            $t->bigInteger('amount_cents'); // signed
            $t->string('stripe_session_id')->nullable()->unique(); // makes webhooks idempotent
            $t->json('meta')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('transactions'); }
};
