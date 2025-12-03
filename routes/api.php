<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\LessonController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\QuizController;

/**
 * فایلی ڕێگاکانی API
 * ئەم فایلە هەموو endpoints ـەکانی API دیاری دەکات
 */

/**
 * ڕێگاکانی Authentication
 * ئەم ڕێگایانە بۆ چوونەژوورەوە و تۆمارکردن بەردەستن
 */
Route::prefix('v1')->group(function () {
    Route::post('register', [AuthController::class, 'register']); // تۆمارکردنی بەکارهێنەری نوێ
    Route::post('login', [AuthController::class, 'login']); // چوونەژوورەوە
});

// ڕێگای دەستکەوتن بە زانیاری بەکارهێنەر (پێویستی بە authentication هەیە)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/**
 * ڕێگاکانی بێ پێداویستی بە authentication
 * ئەم ڕێگایانە بۆ هەمووان بەردەستن
 */
Route::prefix('v1')->group(function () {
    
    // ڕێگاکانی کۆرسەکان - بەردەست بۆ هەموو کەسێک
    Route::get('courses', [CourseController::class, 'index']); // پیشاندانی لیستی کۆرسەکان
    Route::get('courses/{id}', [CourseController::class, 'show']); // پیشاندانی وردەکاریەکانی کۆرسێک
    Route::get('instructors/{id}/courses', [CourseController::class, 'instructorCourses']); // کۆرسەکانی مامۆستایەک
    
    // ڕێگاکانی وانەکان - بەردەست بۆ هەموو کەسێک
    Route::get('courses/{courseId}/lessons', [LessonController::class, 'index']); // وانەکانی کۆرسێک
    Route::get('lessons/{id}', [LessonController::class, 'show']); // وردەکاریەکانی وانەیەک
});

/**
 * ڕێگاکانی پێویستیان بە authentication هەیە
 * ئەم ڕێگایانە تەنها بۆ بەکارهێنەرانی چوونەژوورەوە بەردەستن
 */
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    
    /**
     * ڕێگاکانی پرۆفایل و Authentication
     */
    Route::post('logout', [AuthController::class, 'logout']); // دەرچوون
    Route::get('me', [AuthController::class, 'me']); // زانیاری من
    Route::put('profile', [AuthController::class, 'updateProfile']); // نوێکردنەوەی پرۆفایل
    Route::put('change-password', [AuthController::class, 'changePassword']); // گۆڕینی وشەی نهێنی
    
    /**
     * ڕێگاکانی کۆرسەکان - بەشی بەکارهێنەر
     */
    Route::get('my-courses', [CourseController::class, 'myCourses']); // کۆرسە تۆمارکراوەکانی من
    
    /**
     * ڕێگاکانی کۆرسەکان - بەشی مامۆستا
     * تەنها مامۆستایان و بەڕێوەبەران دەتوانن کۆرس دروست بکەن
     */
    Route::post('courses', [CourseController::class, 'store']); // دروستکردنی کۆرسی نوێ
    Route::put('courses/{id}', [CourseController::class, 'update']); // نوێکردنەوەی کۆرس
    Route::delete('courses/{id}', [CourseController::class, 'destroy']); // سڕینەوەی کۆرس
    
    /**
     * ڕێگاکانی وانەکان - بەشی مامۆستا
     */
    Route::post('courses/{courseId}/lessons', [LessonController::class, 'store']); // دروستکردنی وانەی نوێ
    Route::put('lessons/{id}', [LessonController::class, 'update']); // نوێکردنەوەی وانە
    Route::delete('lessons/{id}', [LessonController::class, 'destroy']); // سڕینەوەی وانە
    
    /**
     * ڕێگاکانی پێشکەوتنی وانەکان - بەشی قوتابی
     */
    Route::post('lessons/{id}/complete', [LessonController::class, 'complete']); // دیاریکردنی وانە وەک تەواوبووە
    Route::get('lessons/{id}/progress', [LessonController::class, 'progress']); // بەدەستهێنانی پێشکەوتن
    
    /**
     * ڕێگاکانی تۆمارکردن - بەشی قوتابی
     */
    Route::post('courses/{courseId}/enroll', [EnrollmentController::class, 'enroll']); // تۆمارکردن لە کۆرسێک
    Route::post('enrollments/{id}/unenroll', [EnrollmentController::class, 'unenroll']); // هەڵوەشاندنەوە
    Route::get('my-enrollments', [EnrollmentController::class, 'myEnrollments']); // تۆمارکردنەکانی من
    Route::get('enrollments/{id}', [EnrollmentController::class, 'show']); // وردەکاریەکانی تۆمارکردنێک
    
    /**
     * ڕێگاکانی تۆمارکردن - بەشی مامۆستا
     */
    Route::get('courses/{courseId}/students', [EnrollmentController::class, 'courseStudents']); // لیستی قوتابیان
    Route::get('courses/{courseId}/enrollment-stats', [EnrollmentController::class, 'enrollmentStats']); // ئامارەکان
    
    /**
     * ڕێگاکانی تاقیکردنەوەکان - بەردەست بۆ هەمووان
     */
    Route::get('courses/{courseId}/quizzes', [QuizController::class, 'index']); // تاقیکردنەوەکانی کۆرسێک
    Route::get('quizzes/{id}', [QuizController::class, 'show']); // وردەکاریەکانی تاقیکردنەوە
    
    /**
     * ڕێگاکانی تاقیکردنەوەکان - بەشی مامۆستا
     */
    Route::post('courses/{courseId}/quizzes', [QuizController::class, 'store']); // دروستکردنی تاقیکردنەوە
    Route::post('quizzes/{quizId}/questions', [QuizController::class, 'addQuestion']); // زیادکردنی پرسیار
    
    /**
     * ڕێگاکانی هەوڵدانی تاقیکردنەوە - بەشی قوتابی
     */
    Route::post('quizzes/{id}/start', [QuizController::class, 'startAttempt']); // دەستپێکردنی هەوڵدان
    Route::post('quiz-attempts/{attemptId}/submit', [QuizController::class, 'submitAttempt']); // ناردنی وەڵامەکان
    Route::get('quiz-attempts/{id}', [QuizController::class, 'attemptResult']); // بەدەستهێنانی ئەنجام
});

/**
 * ناونیشانەکانی ڕێگاکان بە کورتی:
 * 
 * کۆرسەکان:
 * - GET    /api/v1/courses                         - لیستی کۆرسەکان
 * - GET    /api/v1/courses/{id}                    - وردەکاریەکانی کۆرسێک
 * - POST   /api/v1/courses                         - دروستکردنی کۆرسی نوێ (مامۆستا)
 * - PUT    /api/v1/courses/{id}                    - نوێکردنەوەی کۆرس (مامۆستا)
 * - DELETE /api/v1/courses/{id}                    - سڕینەوەی کۆرس (مامۆستا)
 * - GET    /api/v1/my-courses                      - کۆرسە تۆمارکراوەکانی من
 * - GET    /api/v1/instructors/{id}/courses        - کۆرسەکانی مامۆستایەک
 * 
 * وانەکان:
 * - GET    /api/v1/courses/{courseId}/lessons      - وانەکانی کۆرسێک
 * - GET    /api/v1/lessons/{id}                    - وردەکاریەکانی وانەیەک
 * - POST   /api/v1/courses/{courseId}/lessons      - دروستکردنی وانەی نوێ (مامۆستا)
 * - PUT    /api/v1/lessons/{id}                    - نوێکردنەوەی وانە (مامۆستا)
 * - DELETE /api/v1/lessons/{id}                    - سڕینەوەی وانە (مامۆستا)
 * - POST   /api/v1/lessons/{id}/complete           - دیاریکردنی وانە وەک تەواوبووە
 * - GET    /api/v1/lessons/{id}/progress           - پێشکەوتنی وانە
 * 
 * تۆمارکردن:
 * - POST   /api/v1/courses/{courseId}/enroll       - تۆمارکردن لە کۆرسێک
 * - POST   /api/v1/enrollments/{id}/unenroll       - هەڵوەشاندنەوە
 * - GET    /api/v1/my-enrollments                  - تۆمارکردنەکانی من
 * - GET    /api/v1/enrollments/{id}                - وردەکاریەکانی تۆمارکردنێک
 * - GET    /api/v1/courses/{courseId}/students     - لیستی قوتابیان (مامۆستا)
 * - GET    /api/v1/courses/{courseId}/enrollment-stats - ئامارەکان (مامۆستا)
 * 
 * تاقیکردنەوەکان:
 * - GET    /api/v1/courses/{courseId}/quizzes      - تاقیکردنەوەکانی کۆرسێک
 * - GET    /api/v1/quizzes/{id}                    - وردەکاریەکانی تاقیکردنەوە
 * - POST   /api/v1/courses/{courseId}/quizzes      - دروستکردنی تاقیکردنەوە (مامۆستا)
 * - POST   /api/v1/quizzes/{quizId}/questions      - زیادکردنی پرسیار (مامۆستا)
 * - POST   /api/v1/quizzes/{id}/start              - دەستپێکردنی هەوڵدان
 * - POST   /api/v1/quiz-attempts/{id}/submit       - ناردنی وەڵامەکان
 * - GET    /api/v1/quiz-attempts/{id}              - ئەنجامی هەوڵدان
 */
