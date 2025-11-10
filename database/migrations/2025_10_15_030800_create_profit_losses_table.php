<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profit_losses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_id')->nullable()->constrained('cash');
            $table->foreignId('transaction_id')->nullable()->constrained('transactions');
            $table->foreignId('order_id')->nullable()->constrained('orders');
            $table->foreignId('purchase_id')->nullable()->constrained('purchases');
            $table->date('date');
            $table->string('category');
            $table->decimal('amount', 15, 2)->unsigned()->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profit_losses');
    }
};
