<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ئەم کۆچەیە دروستکردنی خشتەی کۆرسەکان دەکات
     * هەر کۆرسێک تایبەتە بە مامۆستایەک و دەتوانێت چەندین وانەی تێدابێت
     */
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            // بەشی ناسنامە
            $table->id(); // IDی یەکتای کۆرس
            
            // زانیاری بنەڕەتی کۆرس
            $table->string('title'); // ناونیشانی کۆرس
            $table->string('slug')->unique(); // URLی یەکتای کۆرس
            $table->text('description'); // وەسفی کۆرس
            $table->text('objectives')->nullable(); // ئامانجەکانی کۆرس
            
            // پەیوەندی بە مامۆستا
            $table->foreignId('instructor_id')->constrained('users')->onDelete('cascade'); // IDی مامۆستا
            
            // زانیاری پێوەر و ڕێکخستن
            $table->enum('level', ['beginner', 'intermediate', 'advanced'])->default('beginner'); // ئاستی کۆرس
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft'); // دۆخی کۆرس
            $table->string('category')->nullable(); // جۆری کۆرس
            
            // زانیاری کات و نرخ
            $table->integer('duration_hours')->nullable(); // ماوەی کۆرس بە کاتژمێر
            $table->decimal('price', 10, 2)->default(0); // نرخی کۆرس
            $table->boolean('is_free')->default(false); // ئایا بەخۆڕاییە
            
            // وێنە و مێدیا
            $table->string('thumbnail')->nullable(); // وێنەی کۆرس
            
            // کاتەکانی دروستکردن و نوێکردنەوە
            $table->timestamps();
            $table->softDeletes(); // بۆ سڕینەوەی نەرم
        });
    }

    /**
     * گەڕاندنەوەی کۆچەکە
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
