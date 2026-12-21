<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // تنفيذ إنشاء الجدول.
    public function up(): void
    {
        Schema::create('cooperatives', function (Blueprint $table) {

            // المعرف الرئيسي لكل تعاونية.
            $table->id();

            // ربط التعاونية بحساب المستخدم الذي يديرها.
            // unique تعني أن المستخدم لا يمكنه امتلاك أكثر من تعاونية.
            $table->foreignId('user_id')
                  ->unique()
                  ->constrained('users')
                  ->cascadeOnDelete();

            // اسم التعاونية.
            $table->string('name');

            // القرية أو المنطقة التي توجد فيها التعاونية.
            $table->string('village');

            // قصة التعاونية وطريقة عملها.
            $table->text('story');

            // سنة تأسيس التعاونية.
            $table->year('founded_year');

            // عدد أعضاء التعاونية.
            $table->unsignedInteger('members_count');

            // هل تقود النساء هذه التعاونية؟
            $table->boolean('women_led')->default(false);

            // مسار شعار التعاونية.
            $table->string('logo')->nullable();

            // مسار صورة الغلاف.
            $table->string('cover_photo')->nullable();

            // هل اختارت الإدارة هذه التعاونية كواجهة مميزة؟
            $table->boolean('is_featured')->default(false);

            // تاريخ الإنشاء والتحديث.
            $table->timestamps();
        });
    }

    // التراجع عن إنشاء الجدول.
    public function down(): void
    {
        // حذف جدول التعاونيات عند rollback.
        Schema::dropIfExists('cooperatives');
    }
};
