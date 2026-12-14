<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran_spp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tagihan_spp_id')
                ->constrained('tagihan_spp')
                ->restrictOnDelete();
            $table->string('order_id')->unique();
            $table->string('transaction_id')
                ->nullable()
                ->unique();
            $table->unsignedBigInteger('gross_amount');
            $table->string('payment_method')->nullable();
            $table->string('transaction_status')->default('pending');
            $table->text('payment_url')->nullable();
            $table->text('snap_token')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_spp');
    }
};