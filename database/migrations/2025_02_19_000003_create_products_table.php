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
            $table->string('name');
            $table->string('sku')->unique();
            $table->text('description')->nullable();
            $table->string('category')->nullable();
            $table->string('unit', 20)->default('pcs');
            $table->decimal('sale_price', 15, 2)->default(0);
            $table->integer('current_stock')->default(0);
            $table->integer('low_stock_alert')->default(10);
            $table->enum('costing_method', ['FIFO', 'LIFO'])->default('FIFO');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
