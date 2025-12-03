<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ئەم کۆچەیە دروستکردنی خشتەی هەوڵدانەکانی تاقیکردنەوە دەکات
     * تۆمارکردنی هەر هەوڵدانێکی قوتابی بۆ تاقیکردنەوە
     */
    public function up(): void
    {
        Schema::create('quiz_attempts', function (Blueprint $table) {
            // بەشی ناسنامە
            $table->id(); // IDی یەکتای هەوڵدان
            
            // پەیوەندیەکان
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // IDی قوتابی
            $table->foreignId('quiz_id')->constrained()->onDelete('cascade'); // IDی تاقیکردنەوە
            $table->foreignId('enrollment_id')->constrained()->onDelete('cascade'); // IDی تۆمارکردن
            
            // زانیاری هەوڵدان
            $table->integer('attempt_number'); // ژمارەی هەوڵدان
            $table->json('answers'); // وەڵامەکانی قوتابی بە JSON
            
            // ئەنجام و نمرە
            $table->decimal('score', 5, 2)->nullable(); // نمرەی بەدەستهاتوو
            $table->decimal('percentage', 5, 2)->nullable(); // ڕێژەی سەدی
            $table->boolean('is_passed')->default(false); // ئایا سەرکەوتووە
            
            // کاتەکانی گرنگ
            $table->timestamp('started_at'); // کاتی دەستپێکردن
            $table->timestamp('submitted_at')->nullable(); // کاتی ناردن
            $table->integer('time_taken_minutes')->nullable(); // کاتی خەرجکراو
            
            // دۆخی هەوڵدان
            $table->enum('status', ['in_progress', 'completed', 'abandoned'])->default('in_progress'); // دۆخی هەوڵدان
            
            // کاتەکانی دروستکردن و نوێکردنەوە
            $table->timestamps();
            
            // ئیندێکسەکان
            $table->index(['user_id', 'quiz_id', 'attempt_number']);
            $table->index('status');
        });
    }

    /**
     * گەڕاندنەوەی کۆچەکە
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
    }
};
