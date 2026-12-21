<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // إنشاء جدول الطلبات
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {

            // المفتاح الأساسي
            $table->id();

            // رقم مرجعي فريد للطلب
            $table->string('reference')->unique();

            // المستخدم الذي قام بالطلب
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // التعاونية المسؤولة عن الطلب
            $table->foreignId('cooperative_id')
                  ->constrained('cooperatives')
                  ->restrictOnDelete();

            // منطقة التوصيل
            $table->foreignId('shipping_zone_id')
                  ->constrained('shipping_zones')
                  ->restrictOnDelete();

            // رمز التخفيض، ويمكن أن يكون فارغاً
            $table->foreignId('promo_code_id')
                  ->nullable()
                  ->constrained('promo_codes')
                  ->nullOnDelete();

            // اسم الشخص الذي سيستلم الطلب
            $table->string('recipient_name')->nullable();

            // رقم هاتف المستلم
            $table->string('recipient_phone')->nullable();

            // عنوان التوصيل
            $table->text('delivery_address');

            // هل الطلب عبارة عن هدية؟
            $table->boolean('is_gift')->default(false);

            // رسالة الهدية، اختيارية
            $table->string('gift_message', 200)->nullable();

            // المبلغ قبل التخفيض
            $table->decimal('subtotal', 10, 2);

            // قيمة التخفيض
            $table->decimal('discount', 10, 2)->default(0);

            // تكلفة التوصيل
            $table->decimal('delivery_fee', 10, 2)->default(0);

            // المبلغ النهائي
            $table->decimal('total', 10, 2);

            // حالة الطلب
            $table->string('status')->default('pending');

            // ملاحظات إضافية، اختيارية
            $table->text('notes')->nullable();

            // تاريخ إنشاء الطلب وتحديثه
            $table->timestamps();
        });
    }

    // التراجع عن إنشاء الجدول
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
