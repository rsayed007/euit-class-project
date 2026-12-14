<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku',100)->unique();
            $table->text('description')->nullable();
            $table->decimal('price',10,2)->default(0.00);
            $table->decimal('sale_price',10,2)->nullable();
            $table->unsignedInteger('stock_qut')->default(0);
            $table->string('thumbnail')->nullable();
            $table->tinyInteger('status')->default(0);

            $table->foreignId('category_id')->constrained()->restrictOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
