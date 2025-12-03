<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مۆدێلی هەوڵدانی تاقیکردنەوە
 * ئەم مۆدێلە هەر هەوڵدانێکی قوتابی بۆ تاقیکردنەوە تۆمار دەکات
 */
class QuizAttempt extends Model
{
    use HasFactory;

    /**
     * خانە پڕکراوەکان بە کۆمەڵ
     */
    protected $fillable = [
        'user_id',
        'quiz_id',
        'enrollment_id',
        'attempt_number',
        'answers',
        'score',
        'percentage',
        'is_passed',
        'started_at',
        'submitted_at',
        'time_taken_minutes',
        'status',
    ];

    /**
     * جۆری داتا بۆ خانەکان
     */
    protected $casts = [
        'answers' => 'array',
        'score' => 'decimal:2',
        'percentage' => 'decimal:2',
        'is_passed' => 'boolean',
        'attempt_number' => 'integer',
        'time_taken_minutes' => 'integer',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    /**
     * پەیوەندی بە قوتابی (بەکارهێنەر)
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * پەیوەندی بە تاقیکردنەوە
     */
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * پەیوەندی بە تۆمارکردن
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    /**
     * فانکشنی سکۆپ بۆ هەوڵدانە تەواوبووەکان
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * فانکشنی سکۆپ بۆ هەوڵدانە سەرکەوتووەکان
     */
    public function scopePassed($query)
    {
        return $query->where('is_passed', true);
    }

    /**
     * دەرکەوتنی دۆخ بە کوردی
     */
    public function getStatusNameAttribute(): string
    {
        return match($this->status) {
            'in_progress' => 'لەبەردەستدایە',
            'completed' => 'تەواوبووە',
            'abandoned' => 'جێهێشتراوە',
            default => $this->status,
        };
    }

    /**
     * دروستکردنی هەوڵدانێکی نوێ
     */
    public static function createNewAttempt($userId, $quizId, $enrollmentId): self
    {
        $lastAttempt = static::where('user_id', $userId)
            ->where('quiz_id', $quizId)
            ->latest('attempt_number')
            ->first();

        $attemptNumber = $lastAttempt ? $lastAttempt->attempt_number + 1 : 1;

        return static::create([
            'user_id' => $userId,
            'quiz_id' => $quizId,
            'enrollment_id' => $enrollmentId,
            'attempt_number' => $attemptNumber,
            'started_at' => now(),
            'status' => 'in_progress',
            'answers' => [],
        ]);
    }

    /**
     * ناردنی وەڵامەکان و ژماردنی نمرە
     */
    public function submit(array $answers): void
    {
        $this->answers = $answers;
        $this->submitted_at = now();
        $this->status = 'completed';

        // ژماردنی کات
        if ($this->started_at) {
            $this->time_taken_minutes = $this->started_at->diffInMinutes($this->submitted_at);
        }

        // ژماردنی نمرە
        $this->calculateScore();
        
        $this->save();
    }

    /**
     * ژماردنی نمرە و ڕێژە
     */
    protected function calculateScore(): void
    {
        $totalScore = 0;
        $totalPoints = 0;
        $questions = $this->quiz->questions;

        foreach ($questions as $question) {
            $totalPoints += $question->points;
            
            if (isset($this->answers[$question->id])) {
                $userAnswer = $this->answers[$question->id];
                $totalScore += $question->getScore($userAnswer);
            }
        }

        $this->score = $totalScore;
        
        if ($totalPoints > 0) {
            $this->percentage = ($totalScore / $totalPoints) * 100;
            $this->is_passed = $this->percentage >= $this->quiz->pass_percentage;
        }
    }

    /**
     * بەدەستهێنانی وەڵامی پرسیارێک
     */
    public function getAnswerForQuestion($questionId)
    {
        return $this->answers[$questionId] ?? null;
    }
}
