<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * مۆدێلی تۆمارکردن
 * ئەم مۆدێلە پەیوەندی نێوان قوتابی و کۆرسەکان ڕێکدەخات
 */
class Enrollment extends Model
{
    use HasFactory;

    /**
     * خانە پڕکراوەکان بە کۆمەڵ
     */
    protected $fillable = [
        'user_id',
        'course_id',
        'status',
        'progress_percentage',
        'completed_at',
        'started_at',
        'last_accessed_at',
        'amount_paid',
        'payment_method',
        'transaction_id',
    ];

    /**
     * جۆری داتا بۆ خانەکان
     */
    protected $casts = [
        'progress_percentage' => 'integer',
        'completed_at' => 'datetime',
        'started_at' => 'datetime',
        'last_accessed_at' => 'datetime',
        'amount_paid' => 'decimal:2',
    ];

    /**
     * پەیوەندی بە قوتابی (بەکارهێنەر)
     * هەر تۆمارکردنێک تایبەتە بە قوتابییەک
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * پەیوەندی بە کۆرس
     * هەر تۆمارکردنێک تایبەتە بە کۆرسێک
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * پەیوەندی بە پێشکەوتنی وانەکان
     * هەر تۆمارکردنێک دەتوانێت چەندین تۆماری پێشکەوتنی وانەی هەبێت
     */
    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    /**
     * پەیوەندی بە هەوڵدانەکانی تاقیکردنەوە
     */
    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /**
     * فانکشنی سکۆپ بۆ تۆمارکردنە چالاکەکان
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * فانکشنی سکۆپ بۆ تۆمارکردنە تەواوبووەکان
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * دەرکەوتنی دۆخ بە کوردی
     */
    public function getStatusNameAttribute(): string
    {
        return match($this->status) {
            'active' => 'چالاک',
            'completed' => 'تەواوبووە',
            'dropped' => 'جێهێشتراوە',
            'expired' => 'بەسەرچووە',
            default => $this->status,
        };
    }

    /**
     * نوێکردنەوەی ڕێژەی پێشکەوتن
     */
    public function updateProgress(): void
    {
        $totalLessons = $this->course->lessons()->count();
        
        if ($totalLessons == 0) {
            $this->progress_percentage = 0;
            $this->save();
            return;
        }

        $completedLessons = $this->lessonProgress()
            ->where('is_completed', true)
            ->count();

        $this->progress_percentage = round(($completedLessons / $totalLessons) * 100);
        
        // ئەگەر هەموو وانەکان تەواوبوون، دۆخەکە بگۆڕە بۆ تەواوبووە
        if ($this->progress_percentage == 100) {
            $this->status = 'completed';
            $this->completed_at = now();
        }

        $this->save();
    }

    /**
     * پشکنینی دەستپێکردنی کۆرس
     */
    public function markAsStarted(): void
    {
        if (!$this->started_at) {
            $this->started_at = now();
            $this->save();
        }
    }

    /**
     * نوێکردنەوەی کاتی کۆتا دەستکەوتن
     */
    public function updateLastAccessed(): void
    {
        $this->last_accessed_at = now();
        $this->save();
    }

    /**
     * پشکنینی تەواوبوونی کۆرس
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}
