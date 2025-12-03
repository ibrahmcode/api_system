<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ئەم کۆچەیە دروستکردنی خشتەی پرسیارەکان دەکات
     * هەر پرسیارێک پارچەیەکە لە تاقیکردنەوەیەک
     */
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            // بەشی ناسنامە
            $table->id(); // IDی یەکتای پرسیار
            
            // پەیوەندی بە تاقیکردنەوە
            $table->foreignId('quiz_id')->constrained()->onDelete('cascade'); // IDی تاقیکردنەوە
            
            // ناوەڕۆکی پرسیار
            $table->text('question_text'); // دەقی پرسیار
            $table->enum('type', ['multiple_choice', 'true_false', 'short_answer'])->default('multiple_choice'); // جۆری پرسیار
            
            // هەڵبژاردەکان (بۆ multiple choice و true/false)
            $table->json('options')->nullable(); // هەڵبژاردەکان بە JSON
            $table->json('correct_answers'); // وەڵامە ڕاستەکان
            
            // زانیاری زیادە
            $table->text('explanation')->nullable(); // ڕوونکردنەوە بۆ وەڵامە ڕاستەکە
            $table->integer('points')->default(1); // نمرەی پرسیار
            $table->integer('order')->default(0); // ڕێزی پرسیار
            
            // کاتەکانی دروستکردن و نوێکردنەوە
            $table->timestamps();
            $table->softDeletes(); // بۆ سڕینەوەی نەرم
            
            // ئیندێکسەکان
            $table->index(['quiz_id', 'order']);
        });
    }

    /**
     * گەڕاندنەوەی کۆچەکە
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
