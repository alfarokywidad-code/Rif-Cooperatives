<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {

            // المفتاح الأساسي
            $table->id();

            // ربط التفاصيل بالطلب
            // عند حذف الطلب تحذف تفاصيله أيضا
            $table->foreignId('order_id')
                  ->constrained('orders')
                  ->cascadeOnDelete();

            // المنتج ويمكن أن يكون فارغا إذا كان العنصر سلة هدايا
            $table->foreignId('product_id')
                  ->nullable()
                  ->constrained('products')
                  ->nullOnDelete();

            // سلة الهدايا ويمكن أن تكون فارغة إذا كان العنصر منتجاً
            $table->foreignId('basket_id')
                  ->nullable()
                  ->constrained('baskets')
                  ->nullOnDelete();

            // اسم العنصر وقت الشراء للاحتفاظ بسجل الطلب
            $table->string('item_name');

            // السعر وقت الشراء
            $table->decimal('unit_price', 10, 2);

            // عدد الوحدات المطلوبة
            $table->unsignedInteger('quantity')->default(1);

            // تاريخ إنشاء السجل وتحديثه
            $table->timestamps();
        });
    }

    // التراجع عن إنشاء الجدول
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
