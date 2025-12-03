<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ئەم کۆچەیە دروستکردنی خشتەی پێشکەوتنی وانەکان دەکات
     * شوێنکەوتنی وانە تەواوکراوەکانی قوتابیان
     */
    public function up(): void
    {
        Schema::create('lesson_progress', function (Blueprint $table) {
            // بەشی ناسنامە
            $table->id(); // IDی یەکتا
            
            // پەیوەندیەکان
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // IDی قوتابی
            $table->foreignId('lesson_id')->constrained()->onDelete('cascade'); // IDی وانە
            $table->foreignId('enrollment_id')->constrained()->onDelete('cascade'); // IDی تۆمارکردن
            
            // زانیاری پێشکەوتن
            $table->boolean('is_completed')->default(false); // ئایا تەواوبووە
            $table->integer('completion_percentage')->default(0); // ڕێژەی تەواوکردن
            $table->integer('time_spent_minutes')->default(0); // کاتی خەرجکراو بە خولەک
            
            // کاتەکانی گرنگ
            $table->timestamp('started_at')->nullable(); // کاتی دەستپێکردن
            $table->timestamp('completed_at')->nullable(); // کاتی تەواوکردن
            $table->timestamp('last_accessed_at')->nullable(); // کۆتا کاتی دەستکەوتن
            
            // کاتەکانی دروستکردن و نوێکردنەوە
            $table->timestamps();
            
            // یەکتاکردنی قوتابی لە وانەیەکدا
            $table->unique(['user_id', 'lesson_id']);
            
            // ئیندێکسەکان بۆ گەڕانی خێرا
            $table->index(['enrollment_id', 'is_completed']);
        });
    }

    /**
     * گەڕاندنەوەی کۆچەکە
     */
    public function down(): void
    {
        Schema::dropIfExists('lesson_progress');
    }
};
