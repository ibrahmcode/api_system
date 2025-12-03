# سیستەمی بەڕێوەبردنی فێربوون (LMS API)

سیستەمێکی تەواوی بەڕێوەبردنی فێربوون بە Laravel API کە تایبەتمەندیەکانی خوارەوەی تێدایە:

## تایبەتمەندیەکان

- ✅ بەڕێوەبردنی کۆرسەکان (CRUD)
- ✅ بەڕێوەبردنی وانەکان 
- ✅ سیستەمی تاقیکردنەوە و پرسیار
- ✅ تۆمارکردنی قوتابیان لە کۆرسەکاندا
- ✅ شوێنکەوتنی پێشکەوتنی قوتابیان
- ✅ سێ جۆر بەکارهێنەر: بەڕێوەبەر، مامۆستا، قوتابی
- ✅ RESTful API بە Laravel Sanctum

## پێداویستیەکان

- PHP >= 8.1
- Composer
- MySQL یان PostgreSQL
- Laravel 11.x

## دامەزراندن

### ١. Clone کردنی پرۆژەکە
```bash
git clone <repository-url>
cd api_system
```

### ٢. دامەزراندنی پاکەجەکان
```bash
composer install
```

### ٣. ڕێکخستنی فایلی .env
```bash
cp .env.example .env
```

دواتر فایلی `.env` دەستکاری بکە و زانیاری بنکەی دراوە دابنێ:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lms_db
DB_USERNAME=root
DB_PASSWORD=
```

### ٤. دروستکردنی کلیلی ئەپڵیکەیشن
```bash
php artisan key:generate
```

### ٥. جێبەجێکردنی Migrations
```bash
php artisan migrate:fresh
```

### ٦. جێبەجێکردنی Seeders (داتای نموونە)
```bash
php artisan db:seed
```

### ٧. دەستپێکردنی سێرڤەر
```bash
php artisan serve
```

سێرڤەر لەسەر `http://127.0.0.1:8000` دەست پێ دەکات

## بەکارهێنەرانی نموونە

لە دوای جێبەجێکردنی seeders، ئەم بەکارهێنەرانە دروست دەبن:

### بەڕێوەبەر
```
ئیمەیڵ: admin@lms.com
وشەی نهێنی: password
```

### مامۆستایان
```
ئیمەیڵ: avan@lms.com
وشەی نهێنی: password

ئیمەیڵ: saman@lms.com
وشەی نهێنی: password
```

### قوتابیان
```
ئیمەیڵ: student1@lms.com تا student5@lms.com
وشەی نهێنی: password
```

## ستراکتەری بنکەی دراوە

### خشتەکان

1. **users** - بەکارهێنەران (بەڕێوەبەر، مامۆستا، قوتابی)
2. **courses** - کۆرسەکان
3. **lessons** - وانەکان
4. **quizzes** - تاقیکردنەوەکان
5. **questions** - پرسیارەکان
6. **enrollments** - تۆمارکردنی قوتابیان لە کۆرسەکاندا
7. **lesson_progress** - پێشکەوتنی قوتابی لە وانەکاندا
8. **quiz_attempts** - هەوڵدانەکانی تاقیکردنەوە

## API Endpoints

### Authentication
تکایە لە دوای Login، Token وەربگرە و لە هەموو داواکاریەکاندا بەکاری بهێنە.

### کۆرسەکان

#### پیشاندانی لیستی کۆرسەکان
```http
GET /api/v1/courses
```
پارامەترەکانی فلتەر:
- `level`: beginner, intermediate, advanced
- `category`: ناوی جۆر
- `is_free`: true/false
- `search`: گەڕان بەپێی ناونیشان

#### پیشاندانی وردەکاریەکانی کۆرسێک
```http
GET /api/v1/courses/{id}
```

#### دروستکردنی کۆرسی نوێ (تەنها مامۆستایان)
```http
POST /api/v1/courses
Authorization: Bearer {token}

{
  "title": "ناونیشانی کۆرس",
  "slug": "course-slug",
  "description": "وەسفی کۆرس",
  "level": "beginner",
  "category": "Web Development",
  "duration_hours": 20,
  "price": 99.99,
  "is_free": false
}
```

#### نوێکردنەوەی کۆرس
```http
PUT /api/v1/courses/{id}
Authorization: Bearer {token}
```

#### سڕینەوەی کۆرس
```http
DELETE /api/v1/courses/{id}
Authorization: Bearer {token}
```

#### کۆرسە تۆمارکراوەکانی من
```http
GET /api/v1/my-courses
Authorization: Bearer {token}
```

### وانەکان

#### پیشاندانی وانەکانی کۆرسێک
```http
GET /api/v1/courses/{courseId}/lessons
```

#### پیشاندانی وردەکاریەکانی وانەیەک
```http
GET /api/v1/lessons/{id}
```

#### دروستکردنی وانەی نوێ (تەنها مامۆستایان)
```http
POST /api/v1/courses/{courseId}/lessons
Authorization: Bearer {token}

{
  "title": "ناونیشانی وانە",
  "slug": "lesson-slug",
  "content": "ناوەڕۆکی وانە",
  "type": "video",
  "duration_minutes": 30,
  "is_free": false
}
```

#### دیاریکردنی وانە وەک تەواوبووە
```http
POST /api/v1/lessons/{id}/complete
Authorization: Bearer {token}
```

### تۆمارکردن

#### تۆمارکردن لە کۆرسێک
```http
POST /api/v1/courses/{courseId}/enroll
Authorization: Bearer {token}
```

#### پیشاندانی تۆمارکردنەکانی من
```http
GET /api/v1/my-enrollments
Authorization: Bearer {token}
```

#### لیستی قوتابیانی کۆرسێک (تەنها مامۆستایان)
```http
GET /api/v1/courses/{courseId}/students
Authorization: Bearer {token}
```

### تاقیکردنەوەکان

#### پیشاندانی تاقیکردنەوەکانی کۆرسێک
```http
GET /api/v1/courses/{courseId}/quizzes
Authorization: Bearer {token}
```

#### دروستکردنی تاقیکردنەوە (تەنها مامۆستایان)
```http
POST /api/v1/courses/{courseId}/quizzes
Authorization: Bearer {token}

{
  "title": "ناونیشانی تاقیکردنەوە",
  "description": "وەسف",
  "pass_percentage": 70,
  "duration_minutes": 30,
  "max_attempts": 3
}
```

#### زیادکردنی پرسیار (تەنها مامۆستایان)
```http
POST /api/v1/quizzes/{quizId}/questions
Authorization: Bearer {token}

{
  "question_text": "دەقی پرسیار",
  "type": "multiple_choice",
  "options": ["هەڵبژاردە 1", "هەڵبژاردە 2", "هەڵبژاردە 3"],
  "correct_answers": ["هەڵبژاردە 1"],
  "points": 10
}
```

#### دەستپێکردنی هەوڵدان بۆ تاقیکردنەوە
```http
POST /api/v1/quizzes/{id}/start
Authorization: Bearer {token}
```

#### ناردنی وەڵامەکان
```http
POST /api/v1/quiz-attempts/{attemptId}/submit
Authorization: Bearer {token}

{
  "answers": {
    "1": "وەڵامی پرسیاری 1",
    "2": "وەڵامی پرسیاری 2"
  }
}
```

## تاقیکردنەوە لە Postman

### ١. دامەزراندنی Postman
[داگرتنی Postman](https://www.postman.com/downloads/)

### ٢. دروستکردنی Collection

#### هەنگاو ١: چوونەژوورەوە (Login)
```http
POST http://127.0.0.1:8000/api/login

Body (JSON):
{
  "email": "student1@lms.com",
  "password": "password"
}
```
Token ـەکە کۆپی بکە بۆ بەکارهێنانی لە داواکاریەکانی تر.

#### هەنگاو ٢: دانانی Token لە Postman
لە Postman:
- بڕۆ بۆ Authorization tab
- Type هەڵبژێرە: Bearer Token
- Token ـەکە بنووسە

#### هەنگاو ٣: تاقیکردنەوەی Endpoints
- لیستی کۆرسەکان وەربگرە
- لە کۆرسێک تۆمار بکە
- وانەیەک تەواو بکە
- تاقیکردنەوەیەک ئەنجام بدە

## نموونەی وەڵامی API

```json
{
  "success": true,
  "message": "لیستی کۆرسەکان بە سەرکەوتوویی بەدەستهات",
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "title": "فێربوونی Laravel لە سەرەتاوە",
        "slug": "laravel-beginners",
        "description": "کۆرسێکی تەواو بۆ فێربوونی Laravel",
        "level": "beginner",
        "status": "published",
        "price": "99.99",
        "is_free": false,
        "instructor": {
          "id": 2,
          "name": "ئاڤان محەمەد",
          "role": "instructor"
        }
      }
    ],
    "total": 3,
    "per_page": 12
  }
}
```

## ستراکتەری فۆڵدەرەکان

```
app/
├── Http/
│   └── Controllers/
│       └── Api/
│           ├── CourseController.php      # بەڕێوەبردنی کۆرسەکان
│           ├── LessonController.php      # بەڕێوەبردنی وانەکان
│           ├── EnrollmentController.php  # بەڕێوەبردنی تۆمارکردن
│           └── QuizController.php        # بەڕێوەبردنی تاقیکردنەوەکان
├── Models/
│   ├── User.php            # مۆدێلی بەکارهێنەر
│   ├── Course.php          # مۆدێلی کۆرس
│   ├── Lesson.php          # مۆدێلی وانە
│   ├── Quiz.php            # مۆدێلی تاقیکردنەوە
│   ├── Question.php        # مۆدێلی پرسیار
│   ├── Enrollment.php      # مۆدێلی تۆمارکردن
│   ├── LessonProgress.php  # مۆدێلی پێشکەوتنی وانە
│   └── QuizAttempt.php     # مۆدێلی هەوڵدانی تاقیکردنەوە

database/
├── migrations/             # خشتەکانی بنکەی دراوە
└── seeders/               # داتای نموونە

routes/
└── api.php                # ڕێگاکانی API
```

## پەیوەندیەکانی بنکەی دراوە

```
User (بەکارهێنەر)
├─ hasMany → Course (وەک مامۆستا)
├─ hasMany → Enrollment (وەک قوتابی)
└─ hasMany → QuizAttempt

Course (کۆرس)
├─ belongsTo → User (مامۆستا)
├─ hasMany → Lesson
├─ hasMany → Quiz
└─ hasMany → Enrollment

Lesson (وانە)
├─ belongsTo → Course
└─ hasMany → LessonProgress

Quiz (تاقیکردنەوە)
├─ belongsTo → Course
├─ belongsTo → Lesson
├─ hasMany → Question
└─ hasMany → QuizAttempt

Enrollment (تۆمارکردن)
├─ belongsTo → User (قوتابی)
├─ belongsTo → Course
├─ hasMany → LessonProgress
└─ hasMany → QuizAttempt
```

## یارمەتی و پشتگیری

ئەگەر هیچ پرسیارێکت هەیە یان کێشەیەکت تووش بوویت، تکایە issue دروست بکە.

## لایسەنس

MIT License

---

**تێبینی**: هەموو کۆمێنتەکان بە زمانی کوردی نووسراون بۆ ئاسانکاری لە تێگەیشتن و بەکارهێنان.
