<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // هذه الدالة تنفذ التعديلات على قاعدة البيانات.
    public function up(): void
    {
        // نعدل جدول users الموجود مسبقاً.
        Schema::table('users', function (Blueprint $table) {

            // نحدد نوع حساب المستخدم.
            // القيمة الافتراضية customer.
            // يمكن أن تكون admin أو cooperative أو customer.
            $table->string('role')->default('customer');

            // رقم الهاتف الخاص بالمستخدم.
            $table->string('phone');

            // مسار صورة المستخدم، ويمكن تركه فارغاً.
            $table->string('photo')->nullable();

            // عنوان التوصيل الافتراضي، ويمكن تركه فارغاً.
            $table->string('address')->nullable();

            // حالة الموافقة على الحساب.
            // القيمة الافتراضية false حسب توجيه المدرب.
            $table->boolean('is_approved')->default(false);
        });
    }

    // هذه الدالة تتراجع عن التعديلات إذا احتجنا إلى rollback.
    public function down(): void
    {
        // نحذف الأعمدة التي أضفناها فقط.
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([
                'role',
                'phone',
                'photo',
                'address',
                'is_approved',
            ]);
        });
    }
};
