<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ئەم کۆچەیە دروستکردنی خشتەی تۆمارکردن دەکات
     * پەیوەندی نێوان قوتابی و کۆرسەکان
     */
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            // بەشی ناسنامە
            $table->id(); // IDی یەکتای تۆمارکردن
            
            // پەیوەندیەکان
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // IDی قوتابی
            $table->foreignId('course_id')->constrained()->onDelete('cascade'); // IDی کۆرس
            
            // دۆخی تۆمارکردن
            $table->enum('status', ['active', 'completed', 'dropped', 'expired'])->default('active'); // دۆخی تۆمار
            
            // زانیاری پێشکەوتن
            $table->integer('progress_percentage')->default(0); // ڕێژەی تەواوکردن
            $table->timestamp('completed_at')->nullable(); // کاتی تەواوکردن
            $table->timestamp('started_at')->nullable(); // کاتی دەستپێکردن
            $table->timestamp('last_accessed_at')->nullable(); // کۆتا کاتی دەستکەوتن
            
            // زانیاری پارەیی
            $table->decimal('amount_paid', 10, 2)->default(0); // بڕی پارەی دراو
            $table->string('payment_method')->nullable(); // شێوازی پارەدان
            $table->string('transaction_id')->nullable(); // IDی مامەڵەی دارایی
            
            // کاتەکانی دروستکردن و نوێکردنەوە
            $table->timestamps();
            
            // یەکتاکردنی قوتابی لە کۆرسێکدا
            $table->unique(['user_id', 'course_id']);
            
            // ئیندێکسەکان
            $table->index('status');
            $table->index('progress_percentage');
        });
    }

    /**
     * گەڕاندنەوەی کۆچەکە
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
