<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * مۆدێلی وانە
 * ئەم مۆدێلە پەیوەندی و کارەکانی خشتەی وانەکان ڕێکدەخات
 */
class Lesson extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * خانە پڕکراوەکان بە کۆمەڵ
     */
    protected $fillable = [
        'course_id',
        'title',
        'slug',
        'content',
        'description',
        'order',
        'duration_minutes',
        'type',
        'video_url',
        'attachment',
        'is_free',
        'is_published',
    ];

    /**
     * جۆری داتا بۆ خانەکان
     */
    protected $casts = [
        'is_free' => 'boolean',
        'is_published' => 'boolean',
        'order' => 'integer',
        'duration_minutes' => 'integer',
    ];

    /**
     * پەیوەندی بە کۆرس
     * هەر وانەیەک تایبەتە بە کۆرسێک
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * پەیوەندی بە پێشکەوتنی وانەکان
     * هەر وانەیەک دەتوانێت چەندین تۆماری پێشکەوتنی هەبێت
     */
    public function progress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    /**
     * پەیوەندی بە تاقیکردنەوەکان
     * هەر وانەیەک دەتوانێت تاقیکردنەوەی هەبێت
     */
    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    /**
     * فانکشنی سکۆپ بۆ وانە بڵاوکراوەکان
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * فانکشنی سکۆپ بۆ وانە بەخۆڕاییەکان
     */
    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    /**
     * فانکشنی سکۆپ بۆ ڕیزکردنی وانەکان
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * دەرکەوتنی جۆری وانە بە کوردی
     */
    public function getTypeNameAttribute(): string
    {
        return match($this->type) {
            'video' => 'ڤیدیۆ',
            'text' => 'دەق',
            'pdf' => 'فایلی PDF',
            'quiz' => 'تاقیکردنەوە',
            default => $this->type,
        };
    }

    /**
     * بەدەستهێنانی وانەی پێشوو
     */
    public function getPreviousLesson()
    {
        return static::where('course_id', $this->course_id)
            ->where('order', '<', $this->order)
            ->orderBy('order', 'desc')
            ->first();
    }

    /**
     * بەدەستهێنانی وانەی دواتر
     */
    public function getNextLesson()
    {
        return static::where('course_id', $this->course_id)
            ->where('order', '>', $this->order)
            ->orderBy('order', 'asc')
            ->first();
    }

    /**
     * پشکنینی تەواوبوونی وانە بۆ بەکارهێنەرێک
     */
    public function isCompletedBy($userId): bool
    {
        return $this->progress()
            ->where('user_id', $userId)
            ->where('is_completed', true)
            ->exists();
    }
}
