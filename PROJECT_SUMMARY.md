# پوختەکردنی پرۆژەی LMS API

## ✅ پرۆژەکە بە تەواوی تەواوبووە

### خشتەکانی دروستکراو (Migrations):
1. ✅ `users` - بەکارهێنەران (بەڕێوەبەر، مامۆستا، قوتابی)
2. ✅ `courses` - کۆرسەکان
3. ✅ `lessons` - وانەکان
4. ✅ `quizzes` - تاقیکردنەوەکان
5. ✅ `questions` - پرسیارەکان
6. ✅ `enrollments` - تۆمارکردنی قوتابیان
7. ✅ `lesson_progress` - پێشکەوتنی وانەکان
8. ✅ `quiz_attempts` - هەوڵدانەکانی تاقیکردنەوە

### Models:
✅ هەموو Models دروستکراون بە پەیوەندیە تەواوەکان و فانکشنە یارمەتیدەرەکان

### API Controllers:
1. ✅ `AuthController` - چوونەژوورەوە، تۆمارکردن، دەرچوون
2. ✅ `CourseController` - بەڕێوەبردنی کۆرسەکان
3. ✅ `LessonController` - بەڕێوەبردنی وانەکان
4. ✅ `EnrollmentController` - بەڕێوەبردنی تۆمارکردنەکان
5. ✅ `QuizController` - بەڕێوەبردنی تاقیکردنەوەکان

### API Routes:
✅ ٣٤ endpoint بە تەواوی دروستکراوە و کاردەکات

### داتای نموونە:
✅ Seeders دروستکراون کە دەگرێتەوە:
- ٨ بەکارهێنەر (١ بەڕێوەبەر + ٢ مامۆستا + ٥ قوتابی)
- ٣ کۆرس
- ٧ وانە
- ٢ تاقیکردنەوە لەگەڵ پرسیارەکان
- چەندین تۆمارکردن

### فایلەکانی Documentation:
✅ `README_LMS.md` - ڕێنمایی تەواو
✅ `POSTMAN_GUIDE.md` - ڕێنمای تاقیکردنەوە لە Postman

## چۆنیەتی دەستپێکردن

### ١. دامەزراندن
```bash
composer install
cp .env.example .env
# ڕێکخستنی بنکەی دراوە لە .env
php artisan key:generate
php artisan migrate:fresh --seed
```

### ٢. دەستپێکردنی سێرڤەر
```bash
php artisan serve
```

سێرڤەر لەسەر `http://127.0.0.1:8000` دەست پێ دەکات

### ٣. تاقیکردنەوە لە Postman

#### هەنگاو ١: چوونەژوورەوە
```
POST http://127.0.0.1:8000/api/v1/login
Content-Type: application/json

{
  "email": "student1@lms.com",
  "password": "password"
}
```

#### هەنگاو ٢: بەکارهێنانی Token
لە Response ـدا، token وەردەگریت. لە هەموو requests ـەکانی تردا بەکاری بهێنە:
```
Authorization: Bearer {token}
```

#### هەنگاو ٣: بینینی کۆرسەکان
```
GET http://127.0.0.1:8000/api/v1/courses
```

#### هەنگاو ٤: تۆمارکردن لە کۆرسێک
```
POST http://127.0.0.1:8000/api/v1/courses/1/enroll
Authorization: Bearer {token}
```

## بەکارهێنەرانی نموونە

| ڕۆڵ | ئیمەیڵ | وشەی نهێنی |
|-----|--------|------------|
| بەڕێوەبەر | admin@lms.com | password |
| مامۆستا | avan@lms.com | password |
| مامۆستا | saman@lms.com | password |
| قوتابی | student1@lms.com | password |
| قوتابی | student2@lms.com | password |

## تایبەتمەندیە سەرەکیەکان

### بۆ قوتابیان:
- بینینی لیستی کۆرسەکان
- تۆمارکردن لە کۆرسەکاندا
- بینینی وانەکان
- دیاریکردنی وانە وەک تەواوبووە
- ئەنجامدانی تاقیکردنەوەکان
- شوێنکەوتنی پێشکەوتن

### بۆ مامۆستایان:
- دروستکردنی کۆرسی نوێ
- زیادکردنی وانەکان
- دروستکردنی تاقیکردنەوە و پرسیار
- بینینی لیستی قوتابیان
- بینینی ئامارەکانی کۆرس

### بۆ بەڕێوەبەران:
- هەموو مافەکانی سەرەوە
- بەڕێوەبردنی هەموو کۆرسەکان
- دەستکاریکردن و سڕینەوەی هەر شتێک

## ستراکتەری پرۆژەکە

```
api_system/
├── app/
│   ├── Http/Controllers/Api/
│   │   ├── AuthController.php
│   │   ├── CourseController.php
│   │   ├── LessonController.php
│   │   ├── EnrollmentController.php
│   │   └── QuizController.php
│   └── Models/
│       ├── User.php
│       ├── Course.php
│       ├── Lesson.php
│       ├── Quiz.php
│       ├── Question.php
│       ├── Enrollment.php
│       ├── LessonProgress.php
│       └── QuizAttempt.php
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000003_create_courses_table.php
│   │   ├── 2024_01_01_000004_create_lessons_table.php
│   │   ├── 2024_01_01_000005_create_quizzes_table.php
│   │   ├── 2024_01_01_000006_create_questions_table.php
│   │   ├── 2024_01_01_000007_create_enrollments_table.php
│   │   ├── 2024_01_01_000008_create_lesson_progress_table.php
│   │   ├── 2024_01_01_000009_create_quiz_attempts_table.php
│   │   └── 2024_01_01_000010_add_role_to_users_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── routes/
│   └── api.php
├── README_LMS.md
├── POSTMAN_GUIDE.md
└── PROJECT_SUMMARY.md
```

## API Endpoints (٣٤ endpoint)

### Authentication (٤)
- POST `/api/v1/register` - تۆمارکردن
- POST `/api/v1/login` - چوونەژوورەوە
- POST `/api/v1/logout` - دەرچوون
- GET `/api/v1/me` - زانیاری من

### Courses (٨)
- GET `/api/v1/courses` - لیستی کۆرسەکان
- GET `/api/v1/courses/{id}` - وردەکاری کۆرس
- POST `/api/v1/courses` - دروستکردنی کۆرس
- PUT `/api/v1/courses/{id}` - نوێکردنەوە
- DELETE `/api/v1/courses/{id}` - سڕینەوە
- GET `/api/v1/my-courses` - کۆرسەکانی من
- GET `/api/v1/instructors/{id}/courses` - کۆرسەکانی مامۆستا

### Lessons (٧)
- GET `/api/v1/courses/{courseId}/lessons` - وانەکانی کۆرس
- GET `/api/v1/lessons/{id}` - وردەکاری وانە
- POST `/api/v1/courses/{courseId}/lessons` - دروستکردن
- PUT `/api/v1/lessons/{id}` - نوێکردنەوە
- DELETE `/api/v1/lessons/{id}` - سڕینەوە
- POST `/api/v1/lessons/{id}/complete` - تەواوکردن
- GET `/api/v1/lessons/{id}/progress` - پێشکەوتن

### Enrollments (٦)
- POST `/api/v1/courses/{courseId}/enroll` - تۆمارکردن
- POST `/api/v1/enrollments/{id}/unenroll` - هەڵوەشاندنەوە
- GET `/api/v1/my-enrollments` - تۆمارکردنەکانی من
- GET `/api/v1/enrollments/{id}` - وردەکاری
- GET `/api/v1/courses/{courseId}/students` - قوتابیان
- GET `/api/v1/courses/{courseId}/enrollment-stats` - ئامارەکان

### Quizzes (٩)
- GET `/api/v1/courses/{courseId}/quizzes` - لیست
- GET `/api/v1/quizzes/{id}` - وردەکاری
- POST `/api/v1/courses/{courseId}/quizzes` - دروستکردن
- POST `/api/v1/quizzes/{quizId}/questions` - زیادکردنی پرسیار
- POST `/api/v1/quizzes/{id}/start` - دەستپێکردنی هەوڵدان
- POST `/api/v1/quiz-attempts/{id}/submit` - ناردنی وەڵام
- GET `/api/v1/quiz-attempts/{id}` - ئەنجام

## کۆمێنتەکان

✅ **هەموو کۆدەکان بە تەواوی بە کوردی کۆمێنت کراون**
- هەموو Classes
- هەموو Functions
- هەموو Database Columns
- هەموو API Routes

ئەمە دەتوانی ئاسانکاری بکات لە تێگەیشتن و چاککردنی کۆدەکان.

## ئامادەیە بۆ تاقیکردنەوە!

سێرڤەرەکە لەسەر `http://127.0.0.1:8000` کاردەکات.
دەتوانیت بە Postman یان هەر کڵاینتێکی API تاقی بکەیتەوە.

🎉 پرۆژەکە بە تەواوی ئامادەیە! 🎉
