<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('user');          // user (pays) | host (earns)
            $t->boolean('is_admin')->default(false);
            $t->string('country')->nullable();
            $t->text('bio')->nullable();
            $t->string('languages')->nullable();
            $t->unsignedInteger('price_per_message_cents')->default(0);
            $t->bigInteger('balance_cents')->default(0);   // money a user can spend
            $t->bigInteger('earnings_cents')->default(0);  // money a host can withdraw
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['role','is_admin','country','bio','languages','price_per_message_cents','balance_cents','earnings_cents']);
        });
    }
};
