<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name');
            $table->string('email');
            $table->string('whatsapp', 30)->nullable();
            $table->unsignedInteger('amount');
            // pending | paid | failed | expired
            $table->string('status', 20)->default('pending')->index();
            $table->string('snap_token')->nullable();
            $table->string('payment_url')->nullable();
            $table->string('payment_type', 50)->nullable();
            $table->string('midtrans_transaction_id')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('download_token', 64)->nullable()->unique();
            $table->unsignedInteger('download_count')->default(0);
            $table->timestamp('mail_sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
