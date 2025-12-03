<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مۆدێلی پێشکەوتنی وانە
 * ئەم مۆدێلە شوێنی پێشکەوتنی قوتابی لە وانەکاندا دەکەوێت
 */
class LessonProgress extends Model
{
    use HasFactory;

    /**
     * ناوی خشتە
     */
    protected $table = 'lesson_progress';

    /**
     * خانە پڕکراوەکان بە کۆمەڵ
     */
    protected $fillable = [
        'user_id',
        'lesson_id',
        'enrollment_id',
        'is_completed',
        'completion_percentage',
        'time_spent_minutes',
        'started_at',
        'completed_at',
        'last_accessed_at',
    ];

    /**
     * جۆری داتا بۆ خانەکان
     */
    protected $casts = [
        'is_completed' => 'boolean',
        'completion_percentage' => 'integer',
        'time_spent_minutes' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'last_accessed_at' => 'datetime',
    ];

    /**
     * پەیوەندی بە قوتابی (بەکارهێنەر)
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * پەیوەندی بە وانە
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * پەیوەندی بە تۆمارکردن
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    /**
     * فانکشنی سکۆپ بۆ وانە تەواوبووەکان
     */
    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }

    /**
     * دیاریکردنی وانە وەک تەواوبووە
     */
    public function markAsCompleted(): void
    {
        $this->is_completed = true;
        $this->completion_percentage = 100;
        $this->completed_at = now();
        $this->save();

        // نوێکردنەوەی پێشکەوتنی تۆمارکردنەکە
        $this->enrollment->updateProgress();
    }

    /**
     * دەستپێکردنی وانە
     */
    public function markAsStarted(): void
    {
        if (!$this->started_at) {
            $this->started_at = now();
            $this->save();

            // دیاریکردنی دەستپێکردنی کۆرسەکە
            $this->enrollment->markAsStarted();
        }
    }

    /**
     * نوێکردنەوەی کاتی کۆتا دەستکەوتن
     */
    public function updateLastAccessed(): void
    {
        $this->last_accessed_at = now();
        $this->save();

        // نوێکردنەوەی کاتی کۆتا دەستکەوتنی تۆمارکردنەکە
        $this->enrollment->updateLastAccessed();
    }

    /**
     * زیادکردنی کاتی خەرجکراو
     */
    public function addTimeSpent(int $minutes): void
    {
        $this->time_spent_minutes += $minutes;
        $this->save();
    }

    /**
     * نوێکردنەوەی ڕێژەی تەواوکردن
     */
    public function updateCompletionPercentage(int $percentage): void
    {
        $this->completion_percentage = min(100, max(0, $percentage));
        
        // ئەگەر گەیشتە ١٠٠٪، وەک تەواوبووە دیاری بکە
        if ($this->completion_percentage == 100 && !$this->is_completed) {
            $this->markAsCompleted();
        } else {
            $this->save();
        }
    }
}
