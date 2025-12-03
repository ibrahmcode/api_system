<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * کۆنترۆڵەری Authentication
 * ئەم کۆنترۆڵەرە چوونەژوورەوە و دەرچوون و تۆمارکردن ڕێکدەخات
 */
class AuthController extends Controller
{
    /**
     * چوونەژوورەوە و بەدەستهێنانی Token
     * POST /api/v1/login
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['ئیمەیڵ یان وشەی نهێنی هەڵەیە'],
            ]);
        }

        // دروستکردنی Token
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'بە سەرکەوتوویی چوویتە ژوورەوە',
            'data' => [
                'user' => $user,
                'token' => $token,
            ]
        ]);
    }

    /**
     * تۆمارکردنی بەکارهێنەری نوێ
     * POST /api/v1/register
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'sometimes|in:student,instructor',
            'bio' => 'nullable|string',
            'expertise' => 'nullable|string',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = $validated['role'] ?? 'student';

        $user = User::create($validated);

        // دروستکردنی Token
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'بە سەرکەوتوویی تۆمارکرایت',
            'data' => [
                'user' => $user,
                'token' => $token,
            ]
        ], 201);
    }

    /**
     * دەرچوون (Logout)
     * POST /api/v1/logout
     */
    public function logout(Request $request): JsonResponse
    {
        // سڕینەوەی هەموو Token ـەکانی بەکارهێنەر
        $request->user()->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'بە سەرکەوتوویی دەرچوویت'
        ]);
    }

    /**
     * بەدەستهێنانی زانیاری بەکارهێنەری ئێستا
     * GET /api/v1/me
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'زانیاری بەکارهێنەر بە سەرکەوتوویی بەدەستهات',
            'data' => $request->user()->load(['enrollments.course', 'createdCourses'])
        ]);
    }

    /**
     * نوێکردنەوەی پرۆفایل
     * PUT /api/v1/profile
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'bio' => 'nullable|string',
            'expertise' => 'nullable|string',
            'avatar' => 'nullable|string',
        ]);

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'پرۆفایل بە سەرکەوتوویی نوێکرایەوە',
            'data' => $user
        ]);
    }

    /**
     * گۆڕینی وشەی نهێنی
     * PUT /api/v1/change-password
     */
    public function changePassword(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'وشەی نهێنی ئێستا هەڵەیە'
            ], 400);
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        // سڕینەوەی هەموو Token ـەکانی کۆن
        $user->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'وشەی نهێنی بە سەرکەوتوویی گۆڕدرا. تکایە دووبارە بچۆ ژوورەوە'
        ]);
    }
}
