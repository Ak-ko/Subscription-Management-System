<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('platform_id')->constrained()->cascadeOnDelete();
            $table->decimal('paid_amount', 12, 2);
            $table->string('currency', 3)->default('MYR');
            $table->timestamp('subscribed_at');
            $table->timestamp('next_subscribed_at')->nullable();
            $table->string('attachment')->nullable();
            $table->string('subscribe_concurrency');
            $table->timestamps();

            $table->index(['user_id', 'platform_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
