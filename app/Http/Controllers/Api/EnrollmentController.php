<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * کۆنترۆڵەری API بۆ تۆمارکردن لە کۆرسەکان
 * ئەم کۆنترۆڵەرە پرۆسەی تۆمارکردنی قوتابیان لە کۆرسەکاندا ڕێکدەخات
 */
class EnrollmentController extends Controller
{
    /**
     * تۆمارکردن لە کۆرسێکدا
     * POST /api/courses/{courseId}/enroll
     */
    public function enroll($courseId): JsonResponse
    {
        $course = Course::findOrFail($courseId);
        $user = auth()->user();

        // پشکنینی تۆمارکردنی پێشوو
        $existingEnrollment = Enrollment::where([
            'user_id' => $user->id,
            'course_id' => $courseId,
        ])->first();

        if ($existingEnrollment) {
            return response()->json([
                'success' => false,
                'message' => 'پێشتر لەم کۆرسە تۆمارکراویت'
            ], 400);
        }

        // دروستکردنی تۆمارکردنی نوێ
        $enrollment = Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $courseId,
            'status' => 'active',
            'amount_paid' => $course->is_free ? 0 : $course->price,
            'payment_method' => $course->is_free ? 'free' : null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'بە سەرکەوتوویی لە کۆرسەکە تۆمارکرایت',
            'data' => $enrollment->load('course')
        ], 201);
    }

    /**
     * هەڵوەشاندنەوەی تۆمارکردن لە کۆرسێک
     * POST /api/enrollments/{id}/unenroll
     */
    public function unenroll($id): JsonResponse
    {
        $enrollment = Enrollment::findOrFail($id);

        // پشکنینی مافی خاوەنداریەتی
        if ($enrollment->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'مافی هەڵوەشاندنەوەی ئەم تۆمارکردنەت نییە'
            ], 403);
        }

        // گۆڕینی دۆخ بۆ جێهێشتراو
        $enrollment->update(['status' => 'dropped']);

        return response()->json([
            'success' => true,
            'message' => 'بە سەرکەوتوویی لە کۆرسەکە هەڵوەشایتەوە'
        ]);
    }

    /**
     * بەدەستهێنانی تۆمارکردنەکانی قوتابی
     * GET /api/my-enrollments
     */
    public function myEnrollments(): JsonResponse
    {
        $user = auth()->user();
        
        $enrollments = $user->enrollments()
            ->with(['course.instructor', 'course.lessons'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'تۆمارکردنەکانت بە سەرکەوتوویی بەدەستهات',
            'data' => $enrollments
        ]);
    }

    /**
     * بەدەستهێنانی وردەکاریەکانی تۆمارکردنێک
     * GET /api/enrollments/{id}
     */
    public function show($id): JsonResponse
    {
        $enrollment = Enrollment::with([
            'course.instructor',
            'course.lessons',
            'lessonProgress',
            'quizAttempts'
        ])->findOrFail($id);

        // پشکنینی مافی دەستکەوتن
        if ($enrollment->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'مافی بینینی ئەم تۆمارکردنەت نییە'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'وردەکاریەکانی تۆمارکردن بە سەرکەوتوویی بەدەستهات',
            'data' => $enrollment
        ]);
    }

    /**
     * بەدەستهێنانی لیستی قوتابیانی کۆرسێک (تەنها بۆ مامۆستا)
     * GET /api/courses/{courseId}/students
     */
    public function courseStudents($courseId): JsonResponse
    {
        $course = Course::findOrFail($courseId);

        // پشکنینی مافی دەستکەوتن
        if ($course->instructor_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'مافی بینینی قوتابیانی ئەم کۆرسەت نییە'
            ], 403);
        }

        $enrollments = Enrollment::where('course_id', $courseId)
            ->with(['student', 'lessonProgress'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'message' => 'لیستی قوتابیان بە سەرکەوتوویی بەدەستهات',
            'data' => $enrollments
        ]);
    }

    /**
     * بەدەستهێنانی ئاماری تۆمارکردنەکان بۆ کۆرسێک
     * GET /api/courses/{courseId}/enrollment-stats
     */
    public function enrollmentStats($courseId): JsonResponse
    {
        $course = Course::findOrFail($courseId);

        // پشکنینی مافی دەستکەوتن
        if ($course->instructor_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'مافی بینینی ئامارەکانت نییە'
            ], 403);
        }

        $stats = [
            'total_enrollments' => Enrollment::where('course_id', $courseId)->count(),
            'active_enrollments' => Enrollment::where('course_id', $courseId)->where('status', 'active')->count(),
            'completed_enrollments' => Enrollment::where('course_id', $courseId)->where('status', 'completed')->count(),
            'dropped_enrollments' => Enrollment::where('course_id', $courseId)->where('status', 'dropped')->count(),
            'average_progress' => Enrollment::where('course_id', $courseId)->avg('progress_percentage') ?? 0,
        ];

        return response()->json([
            'success' => true,
            'message' => 'ئامارەکان بە سەرکەوتوویی بەدەستهات',
            'data' => $stats
        ]);
    }
}
