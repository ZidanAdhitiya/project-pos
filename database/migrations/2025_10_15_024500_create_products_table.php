<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_code')->nullable();
            $table->string('barcode')->nullable();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->constrained('categories');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('status_active')->default(true);
            $table->boolean('status_discount')->default(false);
            $table->string('status_display')->nullable();
            $table->text('note')->nullable();
            $table->integer('position')->default(0);
            $table->string('reminder')->nullable();
            $table->string('link')->nullable();
            $table->date('expire_date')->nullable();
            $table->integer('sold')->default(0);
            $table->unsignedBigInteger('base_unit_id')->nullable();
            $table->integer('base_stock')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
