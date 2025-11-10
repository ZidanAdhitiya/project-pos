<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained('units');
            $table->decimal('conversion_factor', 15, 4)->unsigned()->default(1);
            $table->decimal('purchase_price', 15, 2)->unsigned()->default(0);
            $table->decimal('cost_price', 15, 2)->unsigned()->default(0);
            $table->decimal('price_before_discount', 15, 2)->unsigned()->default(0);
            $table->boolean('is_base')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_units');
    }
};
