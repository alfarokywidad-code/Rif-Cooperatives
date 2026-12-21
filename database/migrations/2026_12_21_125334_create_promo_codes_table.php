<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // إنشاء جدول رموز التخفيض
    public function up(): void
    {
        Schema::create('promo_codes', function (Blueprint $table) {

            // المفتاح الأساسي
            $table->id();

            // رمز التخفيض ويجب ألا يتكرر
            $table->string('code')->unique();

            // نوع التخفيض: percentage أو fixed
            $table->string('discount_type');

            // قيمة التخفيض
            $table->decimal('discount_value', 10, 2);

            // الحد الأدنى لقيمة الطلب للاستفادة من الرمز
            $table->decimal('min_total', 10, 2)->default(0);

            // تاريخ انتهاء صلاحية الرمز
            $table->timestamp('expires_at')->nullable();

            // الحد الأقصى لعدد مرات استخدام الرمز
            $table->unsignedInteger('usage_limit')->nullable();

            // عدد مرات استخدام الرمز، يبدأ من صفر
            $table->unsignedInteger('used_count')->default(0);

            // تحديد ما إذا كان الرمز نشطاً
            $table->boolean('is_active')->default(true);

            // تاريخ الإنشاء والتحديث
            $table->timestamps();
        });
    }

    // حذف الجدول عند التراجع
    public function down(): void
    {
        Schema::dropIfExists('promo_codes');
    }
};
