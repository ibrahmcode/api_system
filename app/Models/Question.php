<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مۆدێلی پرسیار
 * ئەم مۆدێلە پەیوەندی و کارەکانی خشتەی پرسیارەکان ڕێکدەخات
 */
class Question extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * خانە پڕکراوەکان بە کۆمەڵ
     */
    protected $fillable = [
        'quiz_id',
        'question_text',
        'type',
        'options',
        'correct_answers',
        'explanation',
        'points',
        'order',
    ];

    /**
     * جۆری داتا بۆ خانەکان
     */
    protected $casts = [
        'options' => 'array',
        'correct_answers' => 'array',
        'points' => 'integer',
        'order' => 'integer',
    ];

    /**
     * پەیوەندی بە تاقیکردنەوە
     * هەر پرسیارێک تایبەتە بە تاقیکردنەوەیەک
     */
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * فانکشنی سکۆپ بۆ ڕیزکردنی پرسیارەکان
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * دەرکەوتنی جۆری پرسیار بە کوردی
     */
    public function getTypeNameAttribute(): string
    {
        return match($this->type) {
            'multiple_choice' => 'فرە هەڵبژاردە',
            'true_false' => 'ڕاست/هەڵە',
            'short_answer' => 'وەڵامی کورت',
            default => $this->type,
        };
    }

    /**
     * پشکنینی ڕاستی وەڵامی قوتابی
     */
    public function checkAnswer($userAnswer): bool
    {
        // بۆ پرسیاری فرە هەڵبژاردە
        if ($this->type === 'multiple_choice') {
            if (is_array($userAnswer)) {
                sort($userAnswer);
                $correctAnswers = $this->correct_answers;
                sort($correctAnswers);
                return $userAnswer === $correctAnswers;
            }
            return in_array($userAnswer, $this->correct_answers);
        }

        // بۆ پرسیاری ڕاست/هەڵە
        if ($this->type === 'true_false') {
            return $userAnswer == $this->correct_answers[0];
        }

        // بۆ وەڵامی کورت
        if ($this->type === 'short_answer') {
            $userAnswer = strtolower(trim($userAnswer));
            foreach ($this->correct_answers as $correct) {
                if (strtolower(trim($correct)) === $userAnswer) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * بەدەستهێنانی نمرەی قوتابی بەپێی وەڵامەکەی
     */
    public function getScore($userAnswer): int
    {
        return $this->checkAnswer($userAnswer) ? $this->points : 0;
    }
}
