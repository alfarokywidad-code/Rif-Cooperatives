<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // إنشاء جدول مناطق التوصيل
    public function up(): void
    {
        Schema::create('shipping_zones', function (Blueprint $table) {

            // المفتاح الأساسي
            $table->id();

            // اسم منطقة التوصيل
            $table->string('name');

            // تكلفة التوصيل بالدرهم المغربي
            $table->decimal('delivery_fee', 10, 2)->default(0);

            // تحديد ما إذا كانت المنطقة نشطة
            $table->boolean('is_active')->default(true);

            // تاريخ الإنشاء والتحديث
            $table->timestamps();
        });
    }

    // حذف الجدول عند التراجع
    public function down(): void
    {
        Schema::dropIfExists('shipping_zones');
    }
};
