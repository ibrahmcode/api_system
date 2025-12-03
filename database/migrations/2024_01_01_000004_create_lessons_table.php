<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ئەم کۆچەیە دروستکردنی خشتەی وانەکان دەکات
     * هەر وانەیەک پارچەیەکە لە کۆرسێک
     */
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            // بەشی ناسنامە
            $table->id(); // IDی یەکتای وانە
            
            // پەیوەندی بە کۆرس
            $table->foreignId('course_id')->constrained()->onDelete('cascade'); // IDی کۆرس
            
            // زانیاری بنەڕەتی وانە
            $table->string('title'); // ناونیشانی وانە
            $table->string('slug'); // URLی وانە
            $table->text('content'); // ناوەڕۆکی وانە
            $table->text('description')->nullable(); // کورتەیەک لە وانە
            
            // ڕێکخستنی وانە
            $table->integer('order')->default(0); // ڕێزی وانە لە کۆرسەکە
            $table->integer('duration_minutes')->nullable(); // ماوەی وانە بە خولەک
            
            // جۆری ناوەڕۆک
            $table->enum('type', ['video', 'text', 'pdf', 'quiz'])->default('text'); // جۆری وانە
            $table->string('video_url')->nullable(); // بەستەری ڤیدیۆ
            $table->string('attachment')->nullable(); // فایلی هاوپێچ
            
            // دۆخی وانە
            $table->boolean('is_free')->default(false); // ئایا بەخۆڕاییە
            $table->boolean('is_published')->default(true); // ئایا بڵاوکراوەتەوە
            
            // کاتەکانی دروستکردن و نوێکردنەوە
            $table->timestamps();
            $table->softDeletes(); // بۆ سڕینەوەی نەرم
            
            // ئیندێکسەکان بۆ گەڕانی خێرا
            $table->index(['course_id', 'order']);
        });
    }

    /**
     * گەڕاندنەوەی کۆچەکە
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
