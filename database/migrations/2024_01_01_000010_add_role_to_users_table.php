<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * زیادکردنی خانەی ڕۆڵ بۆ خشتەی بەکارهێنەران
     * بۆ جیاکردنەوەی مامۆستا، قوتابی و بەڕێوەبەر
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // زیادکردنی خانەی ڕۆڵ
            $table->enum('role', ['admin', 'instructor', 'student'])->default('student')->after('email');
            
            // زانیاری زیادە بۆ مامۆستایان
            $table->text('bio')->nullable()->after('password'); // ژیاننامە
            $table->string('expertise')->nullable()->after('bio'); // پسپۆڕی
            $table->string('avatar')->nullable()->after('expertise'); // وێنەی پرۆفایل
        });
    }

    /**
     * گەڕاندنەوەی کۆچەکە
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'bio', 'expertise', 'avatar']);
        });
    }
};
