<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * کۆنترۆڵەری API بۆ تاقیکردنەوەکان
 * ئەم کۆنترۆڵەرە هەموو کارەکانی پەیوەست بە تاقیکردنەوەکان ڕێکدەخات
 */
class QuizController extends Controller
{
    /**
     * پیشاندانی تاقیکردنەوەکانی کۆرسێک
     * GET /api/courses/{courseId}/quizzes
     */
    public function index($courseId): JsonResponse
    {
        $quizzes = Quiz::where('course_id', $courseId)
            ->with(['questions'])
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'لیستی تاقیکردنەوەکان بە سەرکەوتوویی بەدەستهات',
            'data' => $quizzes
        ]);
    }

    /**
     * پیشاندانی وردەکاریەکانی تاقیکردنەوەیەک
     * GET /api/quizzes/{id}
     */
    public function show($id): JsonResponse
    {
        $quiz = Quiz::with(['questions', 'course', 'lesson'])->findOrFail($id);

        // پشکنینی بەردەستبوون
        if (!$quiz->isAvailable()) {
            return response()->json([
                'success' => false,
                'message' => 'ئەم تاقیکردنەوەیە لە ئێستادا بەردەست نییە'
            ], 403);
        }

        // بەدەستهێنانی هەوڵدانەکانی پێشوو
        $user = auth()->user();
        $attempts = QuizAttempt::where([
            'user_id' => $user->id,
            'quiz_id' => $id,
        ])->completed()->get();

        return response()->json([
            'success' => true,
            'message' => 'وردەکاریەکانی تاقیکردنەوە بە سەرکەوتوویی بەدەستهات',
            'data' => [
                'quiz' => $quiz,
                'previous_attempts' => $attempts,
                'can_attempt' => $quiz->canUserAttempt($user->id),
            ]
        ]);
    }

    /**
     * دروستکردنی تاقیکردنەوەیەکی نوێ
     * POST /api/courses/{courseId}/quizzes
     */
    public function store(Request $request, $courseId): JsonResponse
    {
        $course = \App\Models\Course::findOrFail($courseId);

        // پشکنینی مافی دروستکردن
        if ($course->instructor_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'مافی دروستکردنی تاقیکردنەوە لەم کۆرسەدا نییە'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'lesson_id' => 'nullable|exists:lessons,id',
            'pass_percentage' => 'integer|min:0|max:100',
            'duration_minutes' => 'nullable|integer|min:1',
            'max_attempts' => 'integer|min:1',
            'shuffle_questions' => 'boolean',
            'show_correct_answers' => 'boolean',
            'is_active' => 'boolean',
            'available_from' => 'nullable|date',
            'available_until' => 'nullable|date|after:available_from',
        ]);

        $validated['course_id'] = $courseId;
        $quiz = Quiz::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'تاقیکردنەوە بە سەرکەوتوویی دروستکرا',
            'data' => $quiz
        ], 201);
    }

    /**
     * زیادکردنی پرسیار بۆ تاقیکردنەوەیەک
     * POST /api/quizzes/{quizId}/questions
     */
    public function addQuestion(Request $request, $quizId): JsonResponse
    {
        $quiz = Quiz::findOrFail($quizId);

        // پشکنینی مافی
        if ($quiz->course->instructor_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'مافی زیادکردنی پرسیارت نییە'
            ], 403);
        }

        $validated = $request->validate([
            'question_text' => 'required|string',
            'type' => 'required|in:multiple_choice,true_false,short_answer',
            'options' => 'nullable|array',
            'correct_answers' => 'required|array',
            'explanation' => 'nullable|string',
            'points' => 'integer|min:1',
            'order' => 'nullable|integer',
        ]);

        $validated['quiz_id'] = $quizId;
        
        // دیاریکردنی ڕێز ئەگەر نەدرابێت
        if (!isset($validated['order'])) {
            $validated['order'] = $quiz->questions()->max('order') + 1;
        }

        $question = Question::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'پرسیار بە سەرکەوتوویی زیادکرا',
            'data' => $question
        ], 201);
    }

    /**
     * دەستپێکردنی هەوڵدانێک بۆ تاقیکردنەوە
     * POST /api/quizzes/{id}/start
     */
    public function startAttempt($id): JsonResponse
    {
        $quiz = Quiz::with('questions')->findOrFail($id);
        $user = auth()->user();

        // پشکنینی بەردەستبوون
        if (!$quiz->isAvailable()) {
            return response()->json([
                'success' => false,
                'message' => 'ئەم تاقیکردنەوەیە لە ئێستادا بەردەست نییە'
            ], 403);
        }

        // پشکنینی مافی هەوڵدان
        if (!$quiz->canUserAttempt($user->id)) {
            return response()->json([
                'success' => false,
                'message' => 'گەیشتوویتە زۆرترین ژمارەی هەوڵدان'
            ], 403);
        }

        // بەدەستهێنانی تۆمارکردن
        $courseId = $quiz->course_id ?? $quiz->lesson->course_id;
        $enrollment = $user->enrollments()
            ->where('course_id', $courseId)
            ->first();

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'پێویستە لە کۆرسەکە تۆمار بکرێیت'
            ], 403);
        }

        // دروستکردنی هەوڵدانی نوێ
        $attempt = QuizAttempt::createNewAttempt($user->id, $id, $enrollment->id);

        // تێکەڵکردنی پرسیارەکان ئەگەر پێویست بێت
        $questions = $quiz->questions;
        if ($quiz->shuffle_questions) {
            $questions = $questions->shuffle();
        }

        return response()->json([
            'success' => true,
            'message' => 'هەوڵدان بە سەرکەوتوویی دەستی پێکرد',
            'data' => [
                'attempt' => $attempt,
                'quiz' => $quiz,
                'questions' => $questions,
            ]
        ]);
    }

    /**
     * ناردنی وەڵامەکان
     * POST /api/quiz-attempts/{attemptId}/submit
     */
    public function submitAttempt(Request $request, $attemptId): JsonResponse
    {
        $attempt = QuizAttempt::with('quiz.questions')->findOrFail($attemptId);

        // پشکنینی مافی خاوەنداریەتی
        if ($attempt->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'مافی ناردنی ئەم هەوڵدانەت نییە'
            ], 403);
        }

        // پشکنینی دۆخ
        if ($attempt->status !== 'in_progress') {
            return response()->json([
                'success' => false,
                'message' => 'ئەم هەوڵدانە پێشتر نێردراوە'
            ], 400);
        }

        $validated = $request->validate([
            'answers' => 'required|array',
        ]);

        $attempt->submit($validated['answers']);

        return response()->json([
            'success' => true,
            'message' => 'وەڵامەکانت بە سەرکەوتوویی نێردرا',
            'data' => [
                'attempt' => $attempt->fresh(),
                'show_correct_answers' => $attempt->quiz->show_correct_answers,
            ]
        ]);
    }

    /**
     * بەدەستهێنانی ئەنجامی هەوڵدانێک
     * GET /api/quiz-attempts/{id}
     */
    public function attemptResult($id): JsonResponse
    {
        $attempt = QuizAttempt::with(['quiz.questions'])->findOrFail($id);

        // پشکنینی مافی دەستکەوتن
        if ($attempt->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'مافی بینینی ئەم ئەنجامەت نییە'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'ئەنجامی هەوڵدان بە سەرکەوتوویی بەدەستهات',
            'data' => $attempt
        ]);
    }
}
