<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // إنشاء جدول سلال الهدايا
    public function up(): void
    {
        Schema::create('baskets', function (Blueprint $table) {

            // المفتاح الأساسي
            $table->id();

            // التعاونية التي أنشأت السلة
            $table->foreignId('cooperative_id')
                  ->constrained('cooperatives')
                  ->cascadeOnDelete();

            // اسم سلة الهدايا
            $table->string('name');

            // وصف محتويات السلة
            $table->text('description');

            // ثمن السلة
            $table->decimal('price', 10, 2);

            // صورة السلة، اختيارية
            $table->string('image')->nullable();

            // السلة غير نشطة افتراضياً
            $table->boolean('is_active')->default(false);

            // تاريخ الإنشاء والتحديث
            $table->timestamps();
        });
    }

    // حذف الجدول عند التراجع
    public function down(): void
    {
        Schema::dropIfExists('baskets');
    }
};