<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * مۆدێلی کۆرس
 * ئەم مۆدێلە پەیوەندی و کارەکانی خشتەی کۆرسەکان ڕێکدەخات
 */
class Course extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * خانە پڕکراوەکان بە کۆمەڵ
     */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'objectives',
        'instructor_id',
        'level',
        'status',
        'category',
        'duration_hours',
        'price',
        'is_free',
        'thumbnail',
    ];

    /**
     * جۆری داتا بۆ خانەکان
     */
    protected $casts = [
        'price' => 'decimal:2',
        'is_free' => 'boolean',
        'duration_hours' => 'integer',
    ];

    /**
     * پەیوەندی بە مامۆستا (بەکارهێنەر)
     * هەر کۆرسێک تایبەتە بە مامۆستایەک
     */
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    /**
     * پەیوەندی بە وانەکان
     * هەر کۆرسێک دەتوانێت چەندین وانەی هەبێت
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    /**
     * پەیوەندی بە تاقیکردنەوەکان
     * هەر کۆرسێک دەتوانێت چەندین تاقیکردنەوەی هەبێت
     */
    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    /**
     * پەیوەندی بە تۆمارکردنەکان
     * هەر کۆرسێک دەتوانێت چەندین قوتابی تۆماری تێدا بکرێت
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * پەیوەندی بە قوتابیان لە ڕێگەی تۆمارکردنەوە
     */
    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments')
            ->withPivot('status', 'progress_percentage', 'completed_at')
            ->withTimestamps();
    }

    /**
     * فانکشنی سکۆپ بۆ کۆرسە بڵاوکراوەکان
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * فانکشنی سکۆپ بۆ کۆرسە بەخۆڕاییەکان
     */
    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    /**
     * فانکشنی سکۆپ بۆ کۆرسەکانی ئاستێکی دیاریکراو
     */
    public function scopeLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    /**
     * دەرکەوتنی ئاستی کۆرس بە کوردی
     */
    public function getLevelNameAttribute(): string
    {
        return match($this->level) {
            'beginner' => 'دەستپێکەر',
            'intermediate' => 'مامناوەند',
            'advanced' => 'پێشکەوتوو',
            default => $this->level,
        };
    }

    /**
     * دەرکەوتنی دۆخی کۆرس بە کوردی
     */
    public function getStatusNameAttribute(): string
    {
        return match($this->status) {
            'draft' => 'ڕەشنووس',
            'published' => 'بڵاوکراوە',
            'archived' => 'ئەرشیڤکراو',
            default => $this->status,
        };
    }

    /**
     * ژماردنی کۆی وانەکان
     */
    public function getTotalLessonsAttribute(): int
    {
        return $this->lessons()->count();
    }

    /**
     * ژماردنی کۆی قوتابیان
     */
    public function getTotalStudentsAttribute(): int
    {
        return $this->enrollments()->where('status', 'active')->count();
    }
}
