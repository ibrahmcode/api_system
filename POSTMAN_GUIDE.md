# کۆلێکشنی Postman بۆ LMS API

## چۆنیەتی بەکارهێنان

### ١. دروستکردنی Environment لە Postman

لە Postman، Environment ـێکی نوێ دروست بکە بەم زانیاریانە:

**ناو:** LMS Local

**Variables:**
```
base_url = http://127.0.0.1:8000/api/v1
token = (بەتاڵ بەجێی بهێڵە - خودکار پڕ دەبێتەوە)
```

### ٢. نموونەی API Requests بۆ Postman

## Authentication

### تۆمارکردنی بەکارهێنەری نوێ (Register)
```
POST {{base_url}}/register

Body (raw - JSON):
{
    "name": "قوتابیی نوێ",
    "email": "newstudent@lms.com",
    "password": "password",
    "password_confirmation": "password",
    "role": "student"
}
```

### چوونەژوورەوە (Login)
```
POST {{base_url}}/login

Body (raw - JSON):
{
    "email": "student1@lms.com",
    "password": "password"
}

Response ـەکە دەگەڕێنێتەوە:
{
    "success": true,
    "message": "بە سەرکەوتوویی چوویتە ژوورەوە",
    "data": {
        "user": {...},
        "token": "1|xxxxxxxxxxxxxxx"
    }
}

Token ـەکە کۆپی بکە بۆ بەکارهێنانی لە داواکاریەکانی تر
```

### زانیاری من (Me)
```
GET {{base_url}}/me
Authorization: Bearer Token
```

### دەرچوون (Logout)
```
POST {{base_url}}/logout
Authorization: Bearer Token
```

## کۆرسەکان (Courses)

### پیشاندانی لیستی کۆرسەکان
```
GET {{base_url}}/courses

پارامەترەکانی Query (ئارەزوومەندانە):
- level=beginner
- category=Web Development
- is_free=true
- search=Laravel
```

### پیشاندانی وردەکاریەکانی کۆرسێک
```
GET {{base_url}}/courses/1
```

### دروستکردنی کۆرسی نوێ (تەنها مامۆستایان)
```
POST {{base_url}}/courses
Authorization: Bearer Token

Body (raw - JSON):
{
    "title": "کۆرسی نوێی Laravel",
    "slug": "new-laravel-course",
    "description": "وەسفی کۆرس",
    "objectives": "ئامانجەکان",
    "level": "beginner",
    "category": "Web Development",
    "duration_hours": 20,
    "price": 99.99,
    "is_free": false
}

تێبینی: پێویستە بە hesabی مامۆستا (avan@lms.com) بچیتە ژوورەوە
```

### کۆرسە تۆمارکراوەکانی من
```
GET {{base_url}}/my-courses
Authorization: Bearer Token
```

## وانەکان (Lessons)

### پیشاندانی وانەکانی کۆرسێک
```
GET {{base_url}}/courses/1/lessons
```

### پیشاندانی وردەکاریەکانی وانەیەک
```
GET {{base_url}}/lessons/1
```

### دروستکردنی وانەی نوێ (تەنها مامۆستایان)
```
POST {{base_url}}/courses/1/lessons
Authorization: Bearer Token

Body (raw - JSON):
{
    "title": "وانەی نوێ",
    "slug": "new-lesson",
    "content": "ناوەڕۆکی وانە",
    "description": "وەسف",
    "type": "video",
    "video_url": "https://example.com/video",
    "duration_minutes": 30,
    "order": 5,
    "is_free": false,
    "is_published": true
}
```

### دیاریکردنی وانە وەک تەواوبووە
```
POST {{base_url}}/lessons/1/complete
Authorization: Bearer Token
```

## تۆمارکردن (Enrollments)

### تۆمارکردن لە کۆرسێک
```
POST {{base_url}}/courses/1/enroll
Authorization: Bearer Token
```

### تۆمارکردنەکانی من
```
GET {{base_url}}/my-enrollments
Authorization: Bearer Token
```

### لیستی قوتابیانی کۆرسێک (تەنها مامۆستایان)
```
GET {{base_url}}/courses/1/students
Authorization: Bearer Token
```

### ئامارەکانی کۆرس (تەنها مامۆستایان)
```
GET {{base_url}}/courses/1/enrollment-stats
Authorization: Bearer Token
```

## تاقیکردنەوەکان (Quizzes)

### پیشاندانی تاقیکردنەوەکانی کۆرسێک
```
GET {{base_url}}/courses/1/quizzes
Authorization: Bearer Token
```

### پیشاندانی وردەکاریەکانی تاقیکردنەوە
```
GET {{base_url}}/quizzes/1
Authorization: Bearer Token
```

### دروستکردنی تاقیکردنەوە (تەنها مامۆستایان)
```
POST {{base_url}}/courses/1/quizzes
Authorization: Bearer Token

Body (raw - JSON):
{
    "title": "تاقیکردنەوەی نوێ",
    "description": "وەسفی تاقیکردنەوە",
    "pass_percentage": 70,
    "duration_minutes": 30,
    "max_attempts": 3,
    "shuffle_questions": true,
    "show_correct_answers": true,
    "is_active": true
}
```

### زیادکردنی پرسیار (تەنها مامۆستایان)
```
POST {{base_url}}/quizzes/1/questions
Authorization: Bearer Token

Body (raw - JSON):
{
    "question_text": "پرسیاری نموونە؟",
    "type": "multiple_choice",
    "options": ["هەڵبژاردە 1", "هەڵبژاردە 2", "هەڵبژاردە 3"],
    "correct_answers": ["هەڵبژاردە 1"],
    "explanation": "ڕوونکردنەوە",
    "points": 10,
    "order": 1
}
```

### دەستپێکردنی هەوڵدانی تاقیکردنەوە
```
POST {{base_url}}/quizzes/1/start
Authorization: Bearer Token
```

### ناردنی وەڵامەکان
```
POST {{base_url}}/quiz-attempts/1/submit
Authorization: Bearer Token

Body (raw - JSON):
{
    "answers": {
        "1": "PHP",
        "2": "ڕاستە",
        "3": "routes/web.php"
    }
}
```

### بەدەستهێنانی ئەنجام
```
GET {{base_url}}/quiz-attempts/1
Authorization: Bearer Token
```

## هەنگاوەکانی تاقیکردنەوە لە Postman

### ١. چوونەژوورەوە وەک قوتابی
```
POST {{base_url}}/login
{
    "email": "student1@lms.com",
    "password": "password"
}
```
Token ـەکە کۆپی بکە

### ٢. بینینی کۆرسە بەردەستەکان
```
GET {{base_url}}/courses
```

### ٣. تۆمارکردن لە کۆرسێک
```
POST {{base_url}}/courses/1/enroll
Authorization: Bearer {token}
```

### ٤. بینینی وانەکانی کۆرس
```
GET {{base_url}}/courses/1/lessons
```

### ٥. بینینی وانەیەک
```
GET {{base_url}}/lessons/1
```

### ٦. دیاریکردنی وانە وەک تەواوبووە
```
POST {{base_url}}/lessons/1/complete
Authorization: Bearer {token}
```

### ٧. دەستپێکردنی تاقیکردنەوە
```
POST {{base_url}}/quizzes/1/start
Authorization: Bearer {token}
```

### ٨. ناردنی وەڵامەکان
```
POST {{base_url}}/quiz-attempts/{attempt_id}/submit
Authorization: Bearer {token}
{
    "answers": {
        "1": "PHP",
        "2": "ڕاستە",
        "3": "routes/web.php"
    }
}
```

## بەکارهێنەرانی نموونە

### قوتابی
```
Email: student1@lms.com
Password: password
```

### مامۆستا  
```
Email: avan@lms.com
Password: password
```

### بەڕێوەبەر
```
Email: admin@lms.com
Password: password
```

## تێبینیەکان

- هەموو endpoints ـەکان کە پێویستیان بە Authentication هەیە، دەبێت Bearer Token لە Header ـدا بنێردرێت
- لە دوای Login، Token ـەکە بپارێزە و لە هەموو داواکاریەکاندا بەکاری بهێنە
- بۆ تاقیکردنەوەی endpoints ـی مامۆستایان، پێویستە بە hesabی مامۆستا بچیتە ژوورەوە
