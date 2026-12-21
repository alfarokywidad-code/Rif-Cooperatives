<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // إنشاء جدول الربط بين السلال والمنتجات
    public function up(): void
    {
        Schema::create('basket_product', function (Blueprint $table) {

            // المفتاح الأساسي
            $table->id();

            // ربط السطر بالسلة
            $table->foreignId('basket_id')
                  ->constrained('baskets')
                  ->cascadeOnDelete();

            // ربط السطر بالمنتج
            $table->foreignId('product_id')
                  ->constrained('products')
                  ->restrictOnDelete();

            // عدد وحدات المنتج داخل السلة
            $table->unsignedInteger('quantity')->default(1);

            // منع تكرار المنتج نفسه داخل السلة
            $table->unique(['basket_id', 'product_id']);
        });
    }

    // حذف جدول الربط عند التراجع
    public function down(): void
    {
        Schema::dropIfExists('basket_product');
    }
};