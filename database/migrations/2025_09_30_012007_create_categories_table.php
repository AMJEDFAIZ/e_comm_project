<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // دالة انشاء الجدول
    public function up(): void
    {                        /* انشاء جدول */
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // معرف الفئة وهو مفتاح اساسي تلقائي
            $table->string('name'); // اسم الفئة من نوع strig
            $table->text('description')->nullable(); // الوصف من نوع text
            $table->text('imagepath')->nullable(); // مسار صورة الفئة من نوع text
            $table->timestamps(); // لانشاء حقول تاريخ الانشاء وتاريخ التحديث للفئة
        });
    }

    /**
     * Reverse the migrations.
     */

    // حذف الجدول
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
