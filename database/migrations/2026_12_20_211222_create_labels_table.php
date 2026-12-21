<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // هذه الدالة تنفذ عند إنشاء الجدول
    public function up(): void
    {
        // إنشاء جدول labels
        Schema::create('labels', function (Blueprint $table) {

            // المفتاح الأساسي للجدول
            $table->id();

            // اسم الوسم، ويجب ألا يتكرر
            $table->string('name')->unique();

            // تاريخ إنشاء السجل وتاريخ آخر تعديل
            $table->timestamps();
        });
    }

    // هذه الدالة تنفذ عند التراجع عن Migration
    public function down(): void
    {
        // حذف جدول labels
        Schema::dropIfExists('labels');
    }
};
