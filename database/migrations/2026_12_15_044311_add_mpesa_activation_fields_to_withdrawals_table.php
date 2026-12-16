<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('withdrawals', function (Blueprint $table) {
            $table->unsignedInteger('activation_fee_kobo')
                ->default(30000);

            $table->string('payment_status')
                ->default('unpaid');

            $table->string('checkout_request_id')
                ->nullable()
                ->unique();

            $table->string('mpesa_receipt')
                ->nullable()
                ->unique();

            $table->timestamp('activated_at')
                ->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('withdrawals', function (Blueprint $table) {
            $table->dropColumn([
                'activation_fee_kobo',
                'payment_status',
                'checkout_request_id',
                'mpesa_receipt',
                'activated_at',
            ]);
        });
    }
};