<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // إنشاء جدول التقييمات
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {

            // المفتاح الأساسي
            $table->id();

            // المستخدم الذي كتب التقييم
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // المنتج الذي تم تقييمه
            $table->foreignId('product_id')
                  ->nullable()
                  ->constrained('products')
                  ->nullOnDelete();

            // سلة الهدايا التي تم تقييمها، ويمكن أن تكون فارغة
            $table->foreignId('basket_id')
                  ->nullable()
                  ->constrained('baskets')
                  ->nullOnDelete();

            // الطلب الذي تم شراء العنصر من خلاله
            $table->foreignId('order_id')
                  ->constrained('orders')
                  ->restrictOnDelete();

            // عدد النجوم
            $table->unsignedTinyInteger('rating');

            // تعليق الزبون
            $table->text('comment')->nullable();

            // تاريخ إنشاء التقييم وتحديثه
            $table->timestamps();
        });
    }

    // التراجع عن إنشاء الجدول
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
