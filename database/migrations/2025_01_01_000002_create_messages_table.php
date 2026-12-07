<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('receiver_id')->constrained('users')->cascadeOnDelete();
            $t->text('body');
            $t->unsignedInteger('cost_cents')->default(0);
            $t->timestamps();
            $t->index(['sender_id', 'receiver_id']);
        });
    }

    public function down(): void { Schema::dropIfExists('messages'); }
};
