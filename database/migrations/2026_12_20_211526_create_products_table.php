<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // تنفيذ إنشاء الجدول
    public function up(): void
    {
        // إنشاء جدول المنتجات
        Schema::create('products', function (Blueprint $table) {

            // المفتاح الأساسي
            $table->id();

            // ربط المنتج بالتعاونية المالكة له
            $table->foreignId('cooperative_id')
                  ->constrained('cooperatives')
                  ->cascadeOnDelete();

            // ربط المنتج بالتصنيف
            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->restrictOnDelete();

            // اسم المنتج
            $table->string('name');

            // وصف المنتج
            $table->text('description');

            // ثمن المنتج بالدرهم المغربي
            $table->decimal('price', 10, 2);

            // الكمية المتوفرة في المخزون
            $table->unsignedInteger('stock')->default(0);

            // صورة المنتج، ويمكن أن تكون فارغة
            $table->string('image')->nullable();

            // المنتج غير نشط افتراضياً
            $table->boolean('is_active')->default(false);

            // تاريخ الإنشاء والتحديث
            $table->timestamps();
        });
    }

    // التراجع عن إنشاء الجدول
    public function down(): void
    {
        // حذف جدول المنتجات
        Schema::dropIfExists('products');
    }
};
