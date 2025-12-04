<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // دالة انشاء الجدول
    public function up(): void
    {                        /* انشاء جدول */
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // معرف المنتج وهو مفتاح اساسي تلقائي
            $table->string('name'); // اسم المنتج من نوع strig
            $table->text('description')->nullable(); // الوصف من نوع text
            $table->integer('quantity')->nullable()->default(0); // الكمية من نوع integer
            $table->decimal('price', 8, 2)->nullable(); // السعر من نوع decimal
            $table->text('imagepath')->nullable(); // مسار صورة المنتج من نوع text
/*             $table->unsignedBigInteger('categorie_id'); // معرف الفئة من نوع unsignedBigInteger   من جدول الفئات
            $table->foreign('categorie_id')->references('id')
            ->on('categories')->onDelete('cascade'); // ربط المفتاح الثانوي للفئة بالمفتاح الاساسي في جدول الفئات
 */            //  او بهذا بدل السطرين الي فوق
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');

            $table->timestamps(); // لانشاء حقول تاريخ الانشاء وتاريخ التحديث للمنتج



        });
    }

    // حذف الجدول
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
