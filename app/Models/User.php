<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * مۆدێلی بەکارهێنەر
 * ئەم مۆدێلە بەکارهێنەران (قوتابی، مامۆستا، بەڕێوەبەر) ڕێکدەخات
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * خانە پڕکراوەکان بە کۆمەڵ
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'bio',
        'expertise',
        'avatar',
    ];

    /**
     * خانەکان کە دەبێت شاردراوەبن
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * جۆری داتا بۆ خانەکان
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * پەیوەندی بە کۆرسەکانی دروستکراو (بۆ مامۆستایان)
     */
    public function createdCourses(): HasMany
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }

    /**
     * پەیوەندی بە تۆمارکردنەکان (بۆ قوتابیان)
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * پەیوەندی بە کۆرسە تۆمارکراوەکان لە ڕێگەی enrollments
     */
    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot('status', 'progress_percentage', 'completed_at')
            ->withTimestamps();
    }

    /**
     * پەیوەندی بە پێشکەوتنی وانەکان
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
     * پشکنینی مامۆستایەتی
     */
    public function isInstructor(): bool
    {
        return $this->role === 'instructor';
    }

    /**
     * پشکنینی قوتابیەتی
     */
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    /**
     * پشکنینی بەڕێوەبەریەتی
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * بەدەستهێنانی ناوی ڕۆڵ بە کوردی
     */
    public function getRoleNameAttribute(): string
    {
        return match($this->role) {
            'admin' => 'بەڕێوەبەر',
            'instructor' => 'مامۆستا',
            'student' => 'قوتابی',
            default => $this->role,
        };
    }
}
