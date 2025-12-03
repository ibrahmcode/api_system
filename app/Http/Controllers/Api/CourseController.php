<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * کۆنترۆڵەری API بۆ کۆرسەکان
 * ئەم کۆنترۆڵەرە هەموو کارەکانی پەیوەست بە کۆرسەکان ڕێکدەخات
 */
class CourseController extends Controller
{
    /**
     * پیشاندانی لیستی هەموو کۆرسەکان
     * GET /api/courses
     */
    public function index(Request $request): JsonResponse
    {
        $query = Course::with(['instructor', 'lessons'])
            ->published();

        // فلتەر بەپێی ئاست
        if ($request->has('level')) {
            $query->where('level', $request->level);
        }

        // فلتەر بەپێی جۆر
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        // فلتەر بەپێی بەخۆڕایی
        if ($request->has('is_free')) {
            $query->where('is_free', $request->boolean('is_free'));
        }

        // گەڕان بەپێی ناونیشان
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $courses = $query->paginate(12);

        return response()->json([
            'success' => true,
            'message' => 'لیستی کۆرسەکان بە سەرکەوتوویی بەدەستهات',
            'data' => $courses
        ]);
    }

    /**
     * پیشاندانی وردەکاریەکانی کۆرسێک
     * GET /api/courses/{id}
     */
    public function show($id): JsonResponse
    {
        $course = Course::with(['instructor', 'lessons', 'quizzes'])
            ->findOrFail($id);

        // پشکنینی مافی دەستکەوتن
        if ($course->status !== 'published' && !auth()->user()?->isInstructor()) {
            return response()->json([
                'success' => false,
                'message' => 'ئەم کۆرسە بەردەست نییە'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'وردەکاریەکانی کۆرس بە سەرکەوتوویی بەدەستهات',
            'data' => $course
        ]);
    }

    /**
     * دروستکردنی کۆرسێکی نوێ (تەنها مامۆستایان)
     * POST /api/courses
     */
    public function store(Request $request): JsonResponse
    {
        // پشکنینی مافی مامۆستایەتی
        if (!auth()->user()->isInstructor() && !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'تەنها مامۆستایان دەتوانن کۆرس دروست بکەن'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:courses,slug',
            'description' => 'required|string',
            'objectives' => 'nullable|string',
            'level' => 'required|in:beginner,intermediate,advanced',
            'category' => 'nullable|string',
            'duration_hours' => 'nullable|integer|min:1',
            'price' => 'nullable|numeric|min:0',
            'is_free' => 'boolean',
            'thumbnail' => 'nullable|string',
        ]);

        $validated['instructor_id'] = auth()->id();
        $validated['status'] = 'draft';

        $course = Course::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'کۆرس بە سەرکەوتوویی دروستکرا',
            'data' => $course
        ], 201);
    }

    /**
     * نوێکردنەوەی کۆرسێک
     * PUT /api/courses/{id}
     */
    public function update(Request $request, $id): JsonResponse
    {
        $course = Course::findOrFail($id);

        // پشکنینی مافی دەستکاریکردن
        if ($course->instructor_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'مافی دەستکاریکردنی ئەم کۆرسەت نییە'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'slug' => 'sometimes|string|unique:courses,slug,' . $id,
            'description' => 'sometimes|string',
            'objectives' => 'nullable|string',
            'level' => 'sometimes|in:beginner,intermediate,advanced',
            'status' => 'sometimes|in:draft,published,archived',
            'category' => 'nullable|string',
            'duration_hours' => 'nullable|integer|min:1',
            'price' => 'nullable|numeric|min:0',
            'is_free' => 'boolean',
            'thumbnail' => 'nullable|string',
        ]);

        $course->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'کۆرس بە سەرکەوتوویی نوێکرایەوە',
            'data' => $course
        ]);
    }

    /**
     * سڕینەوەی کۆرسێک
     * DELETE /api/courses/{id}
     */
    public function destroy($id): JsonResponse
    {
        $course = Course::findOrFail($id);

        // پشکنینی مافی سڕینەوە
        if ($course->instructor_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'مافی سڕینەوەی ئەم کۆرسەت نییە'
            ], 403);
        }

        $course->delete();

        return response()->json([
            'success' => true,
            'message' => 'کۆرس بە سەرکەوتوویی سڕایەوە'
        ]);
    }

    /**
     * بەدەستهێنانی کۆرسەکانی مامۆستایەک
     * GET /api/instructors/{id}/courses
     */
    public function instructorCourses($instructorId): JsonResponse
    {
        $courses = Course::where('instructor_id', $instructorId)
            ->published()
            ->with(['instructor', 'lessons'])
            ->paginate(12);

        return response()->json([
            'success' => true,
            'message' => 'کۆرسەکانی مامۆستا بە سەرکەوتوویی بەدەستهات',
            'data' => $courses
        ]);
    }

    /**
     * بەدەستهێنانی کۆرسە تۆمارکراوەکانی قوتابی
     * GET /api/my-courses
     */
    public function myCourses(): JsonResponse
    {
        $user = auth()->user();
        
        $courses = $user->enrolledCourses()
            ->with(['instructor', 'lessons'])
            ->paginate(12);

        return response()->json([
            'success' => true,
            'message' => 'کۆرسە تۆمارکراوەکانت بە سەرکەوتوویی بەدەستهات',
            'data' => $courses
        ]);
    }
}
