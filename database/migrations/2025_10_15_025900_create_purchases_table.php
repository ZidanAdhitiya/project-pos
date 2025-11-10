<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->date('purchase_date');
            $table->string('purchase_number')->unique();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers');
            $table->unsignedBigInteger('cash_id')->nullable();
            $table->decimal('total_cost', 15, 2)->unsigned()->default(0);
            $table->string('status')->default('pending');
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->string('type_payment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
