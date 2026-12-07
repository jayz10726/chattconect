<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('earnings_kobo')->default(0);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->string('currency', 3)->default('USD');
            $table->bigInteger('amount_kobo')->default(0);
        });

        Schema::create('chat_unlock_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('host_id')->constrained('users')->cascadeOnDelete();
            $table->string('entitlement_key')->nullable()->unique();
            $table->string('paystack_reference')->nullable()->unique();
            $table->text('checkout_url')->nullable();
            $table->unsignedBigInteger('amount_kobo');
            $table->string('status')->default('pending');
            $table->json('meta')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->index(['learner_id', 'host_id', 'status']);
        });

        $pairs = DB::table('messages as message')
            ->join('users as sender', 'sender.id', '=', 'message.sender_id')
            ->join('users as receiver', 'receiver.id', '=', 'message.receiver_id')
            ->whereRaw("(sender.role = 'user' AND receiver.role = 'host') OR (sender.role = 'host' AND receiver.role = 'user')")
            ->selectRaw("CASE WHEN sender.role = 'user' THEN message.sender_id ELSE message.receiver_id END AS learner_id")
            ->selectRaw("CASE WHEN sender.role = 'host' THEN message.sender_id ELSE message.receiver_id END AS host_id")
            ->distinct()
            ->get();

        foreach ($pairs as $pair) {
            DB::table('chat_unlock_payments')->insert([
                'learner_id' => $pair->learner_id,
                'host_id' => $pair->host_id,
                'entitlement_key' => $pair->learner_id.':'.$pair->host_id,
                'amount_kobo' => 0,
                'status' => 'paid',
                'meta' => json_encode(['reason' => 'grandfathered_existing_chat']),
                'paid_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_unlock_payments');

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['currency', 'amount_kobo']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('earnings_kobo');
        });
    }
};
