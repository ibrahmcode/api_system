<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ئەم کۆچەیە دروستکردنی خشتەی تاقیکردنەوەکان دەکات
     * هەر تاقیکردنەوەیەک دەتوانێت بە کۆرس یان وانەیەکەوە بەستراوەبێت
     */
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table) {
            // بەشی ناسنامە
            $table->id(); // IDی یەکتای تاقیکردنەوە
            
            // زانیاری بنەڕەتی
            $table->string('title'); // ناونیشانی تاقیکردنەوە
            $table->text('description')->nullable(); // وەسفی تاقیکردنەوە
            
            // پەیوەندی (دەتوانێت بە کۆرس یان وانەیەکەوە بەستراوەبێت)
            $table->foreignId('course_id')->nullable()->constrained()->onDelete('cascade'); // IDی کۆرس
            $table->foreignId('lesson_id')->nullable()->constrained()->onDelete('cascade'); // IDی وانە
            
            // ڕێکخستنەکانی تاقیکردنەوە
            $table->integer('pass_percentage')->default(60); // ڕێژەی سەرکەوتن
            $table->integer('duration_minutes')->nullable(); // کاتی دیاریکراو بۆ تاقیکردنەوە
            $table->integer('max_attempts')->default(3); // ژمارەی هەوڵدانی مافدار
            $table->boolean('shuffle_questions')->default(false); // تێکەڵکردنی پرسیارەکان
            $table->boolean('show_correct_answers')->default(true); // پیشاندانی وەڵامە ڕاستەکان
            
            // دۆخ و کات
            $table->boolean('is_active')->default(true); // ئایا چالاکە
            $table->timestamp('available_from')->nullable(); // دەست پێکردنی بەردەستبوون
            $table->timestamp('available_until')->nullable(); // کۆتایی بەردەستبوون
            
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
        Schema::dropIfExists('quizzes');
    }
};
