<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * کۆنترۆڵەری API بۆ وانەکان
 * ئەم کۆنترۆڵەرە هەموو کارەکانی پەیوەست بە وانەکان ڕێکدەخات
 */
class LessonController extends Controller
{
    /**
     * پیشاندانی وانەکانی کۆرسێک
     * GET /api/courses/{courseId}/lessons
     */
    public function index($courseId): JsonResponse
    {
        $course = Course::findOrFail($courseId);
        
        $lessons = $course->lessons()
            ->published()
            ->ordered()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'لیستی وانەکان بە سەرکەوتوویی بەدەستهات',
            'data' => $lessons
        ]);
    }

    /**
     * پیشاندانی وردەکاریەکانی وانەیەک
     * GET /api/lessons/{id}
     */
    public function show($id): JsonResponse
    {
        $lesson = Lesson::with(['course', 'quizzes'])->findOrFail($id);

        // پشکنینی مافی دەستکەوتن
        $user = auth()->user();
        if (!$lesson->is_free && !$lesson->is_published) {
            if (!$user || !$user->enrollments()->where('course_id', $lesson->course_id)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'پێویستە لەم کۆرسە تۆمار بکرێیت بۆ بینینی ئەم وانەیە'
                ], 403);
            }
        }

        // نوێکردنەوەی پێشکەوتن
        if ($user) {
            $enrollment = $user->enrollments()
                ->where('course_id', $lesson->course_id)
                ->first();

            if ($enrollment) {
                $progress = LessonProgress::firstOrCreate([
                    'user_id' => $user->id,
                    'lesson_id' => $lesson->id,
                    'enrollment_id' => $enrollment->id,
                ]);
                
                $progress->markAsStarted();
                $progress->updateLastAccessed();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'وردەکاریەکانی وانە بە سەرکەوتوویی بەدەستهات',
            'data' => $lesson
        ]);
    }

    /**
     * دروستکردنی وانەیەکی نوێ
     * POST /api/courses/{courseId}/lessons
     */
    public function store(Request $request, $courseId): JsonResponse
    {
        $course = Course::findOrFail($courseId);

        // پشکنینی مافی دروستکردن
        if ($course->instructor_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'مافی دروستکردنی وانە لەم کۆرسەدا نییە'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string',
            'content' => 'required|string',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'duration_minutes' => 'nullable|integer|min:1',
            'type' => 'required|in:video,text,pdf,quiz',
            'video_url' => 'nullable|url',
            'attachment' => 'nullable|string',
            'is_free' => 'boolean',
            'is_published' => 'boolean',
        ]);

        $validated['course_id'] = $courseId;
        
        // دیاریکردنی ڕێز ئەگەر نەدرابێت
        if (!isset($validated['order'])) {
            $validated['order'] = $course->lessons()->max('order') + 1;
        }

        $lesson = Lesson::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'وانە بە سەرکەوتوویی دروستکرا',
            'data' => $lesson
        ], 201);
    }

    /**
     * نوێکردنەوەی وانەیەک
     * PUT /api/lessons/{id}
     */
    public function update(Request $request, $id): JsonResponse
    {
        $lesson = Lesson::findOrFail($id);
        $course = $lesson->course;

        // پشکنینی مافی دەستکاریکردن
        if ($course->instructor_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'مافی دەستکاریکردنی ئەم وانەیەت نییە'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'slug' => 'sometimes|string',
            'content' => 'sometimes|string',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'duration_minutes' => 'nullable|integer|min:1',
            'type' => 'sometimes|in:video,text,pdf,quiz',
            'video_url' => 'nullable|url',
            'attachment' => 'nullable|string',
            'is_free' => 'boolean',
            'is_published' => 'boolean',
        ]);

        $lesson->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'وانە بە سەرکەوتوویی نوێکرایەوە',
            'data' => $lesson
        ]);
    }

    /**
     * سڕینەوەی وانەیەک
     * DELETE /api/lessons/{id}
     */
    public function destroy($id): JsonResponse
    {
        $lesson = Lesson::findOrFail($id);
        $course = $lesson->course;

        // پشکنینی مافی سڕینەوە
        if ($course->instructor_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'مافی سڕینەوەی ئەم وانەیەت نییە'
            ], 403);
        }

        $lesson->delete();

        return response()->json([
            'success' => true,
            'message' => 'وانە بە سەرکەوتوویی سڕایەوە'
        ]);
    }

    /**
     * دیاریکردنی وانەیەک وەک تەواوبووە
     * POST /api/lessons/{id}/complete
     */
    public function complete($id): JsonResponse
    {
        $lesson = Lesson::findOrFail($id);
        $user = auth()->user();

        // بەدەستهێنانی تۆمارکردن
        $enrollment = $user->enrollments()
            ->where('course_id', $lesson->course_id)
            ->first();

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'پێویستە لەم کۆرسە تۆمار بکرێیت'
            ], 403);
        }

        // بەدەستهێنانی یان دروستکردنی تۆماری پێشکەوتن
        $progress = LessonProgress::firstOrCreate([
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
            'enrollment_id' => $enrollment->id,
        ]);

        $progress->markAsCompleted();

        return response()->json([
            'success' => true,
            'message' => 'وانە وەک تەواوبووە دیاریکرا',
            'data' => [
                'progress' => $progress,
                'enrollment_progress' => $enrollment->fresh()->progress_percentage
            ]
        ]);
    }

    /**
     * بەدەستهێنانی پێشکەوتنی قوتابی لە وانەیەکدا
     * GET /api/lessons/{id}/progress
     */
    public function progress($id): JsonResponse
    {
        $lesson = Lesson::findOrFail($id);
        $user = auth()->user();

        $enrollment = $user->enrollments()
            ->where('course_id', $lesson->course_id)
            ->first();

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'لەم کۆرسە تۆمار نەکراویت'
            ], 403);
        }

        $progress = LessonProgress::where([
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
            'enrollment_id' => $enrollment->id,
        ])->first();

        return response()->json([
            'success' => true,
            'message' => 'پێشکەوتنی وانە بە سەرکەوتوویی بەدەستهات',
            'data' => $progress
        ]);
    }
}
