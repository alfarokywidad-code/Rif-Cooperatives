<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // إنشاء جدول الربط
    public function up(): void
    {
        Schema::create('label_product', function (Blueprint $table) {

            // المفتاح الأساسي
            $table->id();

            // ربط الوسم بجدول labels
            $table->foreignId('label_id')
                  ->constrained('labels')
                  ->cascadeOnDelete();

            // ربط المنتج بجدول products
            $table->foreignId('product_id')
                  ->constrained('products')
                  ->cascadeOnDelete();

            // منع تكرار نفس الوسم للمنتج نفسه
            $table->unique(['label_id', 'product_id']);
        });
    }

    // حذف جدول الربط عند التراجع
    public function down(): void
    {
        Schema::dropIfExists('label_product');
    }
};
