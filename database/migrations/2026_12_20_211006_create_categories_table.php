<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // إنشاء جدول categories.
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {

            // المعرف الرئيسي لكل تصنيف.
            $table->id();

            // اسم التصنيف، مثل Honey أو Olive Oil.
            $table->string('name')->unique();

            // تاريخ إنشاء التصنيف وتحديثه.
            $table->timestamps();
        });
    }

    // التراجع عن إنشاء الجدول.
    public function down(): void
    {
        // حذف جدول التصنيفات.
        Schema::dropIfExists('categories');
    }
};

