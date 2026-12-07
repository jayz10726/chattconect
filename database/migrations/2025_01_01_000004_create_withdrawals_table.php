<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('withdrawals', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unsignedBigInteger('amount_cents');
            $t->text('payout_details'); // e.g. PayPal email / M-Pesa number / bank info
            $t->string('status')->default('pending'); // pending | paid | rejected
            $t->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('withdrawals'); }
};
