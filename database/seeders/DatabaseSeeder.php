<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * سیدەری بنەڕەتی بۆ دروستکردنی داتای نموونە
 * ئەم سیدەرە داتای نموونە دروست دەکات بۆ تاقیکردنەوە لە Postman
 */
class DatabaseSeeder extends Seeder
{
    /**
     * جێبەجێکردنی سیدەرەکان
     */
    public function run(): void
    {
        // ١. دروستکردنی بەکارهێنەران (مامۆستایان و قوتابیان)
        $this->createUsers();
        
        // ٢. دروستکردنی کۆرسەکان
        $courses = $this->createCourses();
        
        // ٣. دروستکردنی وانەکان بۆ هەر کۆرسێک
        $this->createLessons($courses);
        
        // ٤. دروستکردنی تاقیکردنەوەکان و پرسیارەکان
        $this->createQuizzes($courses);
        
        // ٥. تۆمارکردنی هەندێک قوتابی لە کۆرسەکاندا
        $this->createEnrollments($courses);
    }

    /**
     * دروستکردنی بەکارهێنەران
     */
    private function createUsers(): void
    {
        // دروستکردنی بەڕێوەبەر
        User::create([
            'name' => 'بەڕێوەبەر',
            'email' => 'admin@lms.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'bio' => 'بەڕێوەبەری سیستەمی LMS',
        ]);

        // دروستکردنی مامۆستایان
        User::create([
            'name' => 'ئاڤان محەمەد',
            'email' => 'avan@lms.com',
            'password' => Hash::make('password'),
            'role' => 'instructor',
            'bio' => 'مامۆستای پسپۆڕی زمانی PHP و Laravel',
            'expertise' => 'Web Development, PHP, Laravel',
        ]);

        User::create([
            'name' => 'سامان ئەحمەد',
            'email' => 'saman@lms.com',
            'password' => Hash::make('password'),
            'role' => 'instructor',
            'bio' => 'مامۆستای پسپۆڕی JavaScript و React',
            'expertise' => 'Frontend Development, JavaScript, React',
        ]);

        // دروستکردنی قوتابیان
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name' => "قوتابی {$i}",
                'email' => "student{$i}@lms.com",
                'password' => Hash::make('password'),
                'role' => 'student',
            ]);
        }
    }

    /**
     * دروستکردنی کۆرسەکان
     */
    private function createCourses(): array
    {
        $instructor1 = User::where('email', 'avan@lms.com')->first();
        $instructor2 = User::where('email', 'saman@lms.com')->first();

        $courses = [
            Course::create([
                'title' => 'فێربوونی Laravel لە سەرەتاوە',
                'slug' => 'laravel-beginners',
                'description' => 'کۆرسێکی تەواو بۆ فێربوونی Laravel Framework لە سەرەتاوە تا ئاستی پێشکەوتوو',
                'objectives' => 'فێربوونی بنەڕەتەکانی Laravel، دروستکردنی API، کارکردن لەگەڵ بنکەی دراوە',
                'instructor_id' => $instructor1->id,
                'level' => 'beginner',
                'status' => 'published',
                'category' => 'Web Development',
                'duration_hours' => 20,
                'price' => 99.99,
                'is_free' => false,
            ]),

            Course::create([
                'title' => 'React بۆ دەستپێکەران',
                'slug' => 'react-beginners',
                'description' => 'فێربوونی React.js و دروستکردنی ئەپڵیکەیشنە مۆدێرنەکان',
                'objectives' => 'تێگەیشتن لە Component، State Management، Hooks',
                'instructor_id' => $instructor2->id,
                'level' => 'beginner',
                'status' => 'published',
                'category' => 'Frontend Development',
                'duration_hours' => 15,
                'price' => 79.99,
                'is_free' => false,
            ]),

            Course::create([
                'title' => 'دروستکردنی RESTful API',
                'slug' => 'restful-api',
                'description' => 'فێربوونی دروستکردنی API بە Laravel و باشترین پراکتیسەکان',
                'objectives' => 'Authentication، Authorization، Resource Controllers',
                'instructor_id' => $instructor1->id,
                'level' => 'intermediate',
                'status' => 'published',
                'category' => 'Backend Development',
                'duration_hours' => 12,
                'price' => 0,
                'is_free' => true,
            ]),
        ];

        return $courses;
    }

    /**
     * دروستکردنی وانەکان بۆ کۆرسەکان
     */
    private function createLessons(array $courses): void
    {
        // وانەکان بۆ کۆرسی یەکەم (Laravel)
        $laravelLessons = [
            [
                'title' => 'ناساندنی Laravel',
                'content' => 'Laravel فریموۆرکێکی بەهێز و مۆدێرنە بۆ دروستکردنی ئەپڵیکەیشنی وێب',
                'description' => 'لەم وانەیەدا دەناسرێنین بە Laravel و تایبەتمەندیەکانی',
                'type' => 'video',
                'video_url' => 'https://example.com/video1',
                'duration_minutes' => 30,
                'order' => 1,
                'is_free' => true,
            ],
            [
                'title' => 'دامەزراندنی Laravel',
                'content' => 'هەنگاوەکانی دامەزراندنی Laravel و پێکهاتەکانی پێویست',
                'description' => 'فێربوونی دامەزراندنی Laravel بە Composer',
                'type' => 'text',
                'duration_minutes' => 20,
                'order' => 2,
                'is_free' => true,
            ],
            [
                'title' => 'Routing لە Laravel',
                'content' => 'فێربوونی سیستەمی Routing لە Laravel و چۆنیەتی دروستکردنی routes',
                'description' => 'تێگەیشتن لە Route-ing و پاراستنی routes',
                'type' => 'video',
                'video_url' => 'https://example.com/video2',
                'duration_minutes' => 45,
                'order' => 3,
                'is_free' => false,
            ],
            [
                'title' => 'Controllers و MVC Pattern',
                'content' => 'فێربوونی دروستکردنی Controller و کارکردن بە پاترنی MVC',
                'description' => 'MVC Pattern و ڕۆڵی Controllers',
                'type' => 'video',
                'video_url' => 'https://example.com/video3',
                'duration_minutes' => 50,
                'order' => 4,
                'is_free' => false,
            ],
        ];

        foreach ($laravelLessons as $lessonData) {
            $lessonData['course_id'] = $courses[0]->id;
            $lessonData['slug'] = Str::slug($lessonData['title']);
            $lessonData['is_published'] = true;
            Lesson::create($lessonData);
        }

        // وانەکان بۆ کۆرسی دووەم (React)
        $reactLessons = [
            [
                'title' => 'ناساندنی React',
                'content' => 'React کتێبخانەیەکە بۆ دروستکردنی User Interface',
                'description' => 'بنەڕەتەکانی React و تایبەتمەندیەکانی',
                'type' => 'video',
                'video_url' => 'https://example.com/react1',
                'duration_minutes' => 25,
                'order' => 1,
                'is_free' => true,
            ],
            [
                'title' => 'Components لە React',
                'content' => 'فێربوونی دروستکردنی Component و جۆرەکانی',
                'description' => 'Functional و Class Components',
                'type' => 'video',
                'video_url' => 'https://example.com/react2',
                'duration_minutes' => 40,
                'order' => 2,
                'is_free' => false,
            ],
            [
                'title' => 'State و Props',
                'content' => 'تێگەیشتن لە State Management و Props',
                'description' => 'چۆنیەتی ناردنی داتا نێوان Components',
                'type' => 'video',
                'video_url' => 'https://example.com/react3',
                'duration_minutes' => 45,
                'order' => 3,
                'is_free' => false,
            ],
        ];

        foreach ($reactLessons as $lessonData) {
            $lessonData['course_id'] = $courses[1]->id;
            $lessonData['slug'] = Str::slug($lessonData['title']);
            $lessonData['is_published'] = true;
            Lesson::create($lessonData);
        }
    }

    /**
     * دروستکردنی تاقیکردنەوەکان و پرسیارەکان
     */
    private function createQuizzes(array $courses): void
    {
        // تاقیکردنەوە بۆ کۆرسی یەکەم
        $quiz1 = Quiz::create([
            'title' => 'تاقیکردنەوەی بنەڕەتەکانی Laravel',
            'description' => 'تاقیکردنەوە بۆ پشکنینی تێگەیشتنت لە بنەڕەتەکانی Laravel',
            'course_id' => $courses[0]->id,
            'pass_percentage' => 70,
            'duration_minutes' => 30,
            'max_attempts' => 3,
            'shuffle_questions' => true,
            'show_correct_answers' => true,
            'is_active' => true,
        ]);

        // پرسیارەکان بۆ تاقیکردنەوەی یەکەم
        $questions1 = [
            [
                'question_text' => 'Laravel فریموۆرکێکی کام زمانە؟',
                'type' => 'multiple_choice',
                'options' => ['PHP', 'JavaScript', 'Python', 'Ruby'],
                'correct_answers' => ['PHP'],
                'explanation' => 'Laravel فریموۆرکێکی زمانی PHP یە',
                'points' => 10,
                'order' => 1,
            ],
            [
                'question_text' => 'ئایا Laravel پاترنی MVC بەکار دەهێنێت؟',
                'type' => 'true_false',
                'options' => ['ڕاستە', 'هەڵەیە'],
                'correct_answers' => ['ڕاستە'],
                'explanation' => 'Laravel بە تەواوی پاترنی MVC بەکار دەهێنێت',
                'points' => 5,
                'order' => 2,
            ],
            [
                'question_text' => 'کام فایل بەکار دێت بۆ دیاریکردنی routes لە Laravel؟',
                'type' => 'multiple_choice',
                'options' => ['routes/web.php', 'app/routes.php', 'config/routes.php', 'routes.php'],
                'correct_answers' => ['routes/web.php'],
                'explanation' => 'فایلی routes/web.php بەکار دێت بۆ دیاریکردنی web routes',
                'points' => 10,
                'order' => 3,
            ],
        ];

        foreach ($questions1 as $questionData) {
            $questionData['quiz_id'] = $quiz1->id;
            Question::create($questionData);
        }

        // تاقیکردنەوە بۆ کۆرسی دووەم
        $quiz2 = Quiz::create([
            'title' => 'تاقیکردنەوەی React Components',
            'description' => 'تاقیکردنەوە بۆ پشکنینی تێگەیشتنت لە React Components',
            'course_id' => $courses[1]->id,
            'pass_percentage' => 60,
            'duration_minutes' => 20,
            'max_attempts' => 3,
            'shuffle_questions' => false,
            'show_correct_answers' => true,
            'is_active' => true,
        ]);

        // پرسیارەکان بۆ تاقیکردنەوەی دووەم
        $questions2 = [
            [
                'question_text' => 'React کتێبخانەیەکی کام کۆمپانیایە؟',
                'type' => 'multiple_choice',
                'options' => ['Facebook', 'Google', 'Microsoft', 'Apple'],
                'correct_answers' => ['Facebook'],
                'explanation' => 'React دروستکراوی کۆمپانیای Facebook (Meta) یە',
                'points' => 10,
                'order' => 1,
            ],
            [
                'question_text' => 'ئایا لە React دەتوانین چەندین Component لە یەک فایلدا دابنێین؟',
                'type' => 'true_false',
                'options' => ['ڕاستە', 'هەڵەیە'],
                'correct_answers' => ['ڕاستە'],
                'explanation' => 'دەتوانین چەندین Component لە یەک فایلدا دابنێین بەڵام پێشنیار ناکرێت',
                'points' => 5,
                'order' => 2,
            ],
        ];

        foreach ($questions2 as $questionData) {
            $questionData['quiz_id'] = $quiz2->id;
            Question::create($questionData);
        }
    }

    /**
     * دروستکردنی تۆمارکردنەکان
     */
    private function createEnrollments(array $courses): void
    {
        // بەدەستهێنانی قوتابیان
        $students = User::where('role', 'student')->get();

        // تۆمارکردنی قوتابیانی یەکەم و دووەم لە هەموو کۆرسەکاندا
        foreach ($students->take(2) as $student) {
            foreach ($courses as $course) {
                Enrollment::create([
                    'user_id' => $student->id,
                    'course_id' => $course->id,
                    'status' => 'active',
                    'progress_percentage' => rand(0, 50),
                    'amount_paid' => $course->price,
                    'payment_method' => $course->is_free ? 'free' : 'credit_card',
                    'started_at' => now()->subDays(rand(1, 30)),
                ]);
            }
        }

        // تۆمارکردنی قوتابیانی تر لە هەندێک کۆرس
        foreach ($students->skip(2) as $student) {
            $randomCourse = $courses[array_rand($courses)];
            Enrollment::create([
                'user_id' => $student->id,
                'course_id' => $randomCourse->id,
                'status' => 'active',
                'progress_percentage' => rand(0, 100),
                'amount_paid' => $randomCourse->price,
                'payment_method' => $randomCourse->is_free ? 'free' : 'credit_card',
                'started_at' => now()->subDays(rand(1, 60)),
            ]);
        }
    }
}
