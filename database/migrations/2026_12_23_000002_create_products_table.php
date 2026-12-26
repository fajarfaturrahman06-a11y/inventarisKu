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
            // Foreign key ke categories; kategori tidak bisa dihapus
            // selama masih ada produk (restrict).
            $table->foreignId('category_id')
                ->constrained()
                ->restrictOnDelete();
            $table->string('name', 120);
            $table->string('sku', 50)->unique();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price')->default(0); // Rupiah, tanpa desimal
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('min_stock')->default(5);
            $table->timestamps();

            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
