<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * مۆدێلی تاقیکردنەوە
 * ئەم مۆدێلە پەیوەندی و کارەکانی خشتەی تاقیکردنەوەکان ڕێکدەخات
 */
class Quiz extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * خانە پڕکراوەکان بە کۆمەڵ
     */
    protected $fillable = [
        'title',
        'description',
        'course_id',
        'lesson_id',
        'pass_percentage',
        'duration_minutes',
        'max_attempts',
        'shuffle_questions',
        'show_correct_answers',
        'is_active',
        'available_from',
        'available_until',
    ];

    /**
     * جۆری داتا بۆ خانەکان
     */
    protected $casts = [
        'pass_percentage' => 'integer',
        'duration_minutes' => 'integer',
        'max_attempts' => 'integer',
        'shuffle_questions' => 'boolean',
        'show_correct_answers' => 'boolean',
        'is_active' => 'boolean',
        'available_from' => 'datetime',
        'available_until' => 'datetime',
    ];

    /**
     * پەیوەندی بە کۆرس
     * تاقیکردنەوە دەتوانێت بە کۆرسێکەوە بەستراوەبێت
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * پەیوەندی بە وانە
     * تاقیکردنەوە دەتوانێت بە وانەیەکەوە بەستراوەبێت
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * پەیوەندی بە پرسیارەکان
     * هەر تاقیکردنەوەیەک دەتوانێت چەندین پرسیاری هەبێت
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }

    /**
     * پەیوەندی بە هەوڵدانەکان
     * هەر تاقیکردنەوەیەک دەتوانێت چەندین هەوڵدانی هەبێت
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /**
     * فانکشنی سکۆپ بۆ تاقیکردنەوە چالاکەکان
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * فانکشنی سکۆپ بۆ تاقیکردنەوە بەردەستەکان
     */
    public function scopeAvailable($query)
    {
        $now = now();
        return $query->where('is_active', true)
            ->where(function($q) use ($now) {
                $q->whereNull('available_from')
                  ->orWhere('available_from', '<=', $now);
            })
            ->where(function($q) use ($now) {
                $q->whereNull('available_until')
                  ->orWhere('available_until', '>=', $now);
            });
    }

    /**
     * پشکنینی بەردەستبوونی تاقیکردنەوە
     */
    public function isAvailable(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();
        
        if ($this->available_from && $this->available_from > $now) {
            return false;
        }

        if ($this->available_until && $this->available_until < $now) {
            return false;
        }

        return true;
    }

    /**
     * بەدەستهێنانی کۆی پرسیارەکان
     */
    public function getTotalQuestionsAttribute(): int
    {
        return $this->questions()->count();
    }

    /**
     * بەدەستهێنانی کۆی نمرە
     */
    public function getTotalPointsAttribute(): int
    {
        return $this->questions()->sum('points');
    }

    /**
     * پشکنینی مافی هەوڵدانی قوتابی
     */
    public function canUserAttempt($userId): bool
    {
        $attemptCount = $this->attempts()
            ->where('user_id', $userId)
            ->where('status', 'completed')
            ->count();

        return $attemptCount < $this->max_attempts;
    }

    /**
     * بەدەستهێنانی باشترین هەوڵدانی قوتابی
     */
    public function getBestAttempt($userId)
    {
        return $this->attempts()
            ->where('user_id', $userId)
            ->where('status', 'completed')
            ->orderBy('percentage', 'desc')
            ->first();
    }
}
