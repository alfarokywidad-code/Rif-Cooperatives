<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // إضافة منطقة الشحن إلى المستخدمين
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // ربط المستخدم بمنطقة الشحن
            // nullable لأن المستخدم قد لا يحدد عنوان التوصيل بعد
            $table->foreignId('shipping_zone_id')
                  ->nullable()
                  ->constrained('shipping_zones')
                  ->nullOnDelete();
        });
    }

    // التراجع عن التعديل
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // حذف المفتاح الخارجي أولاً
            $table->dropForeign(['shipping_zone_id']);

            // حذف العمود
            $table->dropColumn('shipping_zone_id');
        });
    }
};
