<?php

namespace Database\Seeders;

use App\Enums\CourseStatus;
use App\Enums\EnrollmentStatus;
use App\Enums\MaterialType;
use App\Enums\QuizQuestionType;
use App\Models\Assignment;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\ForumReply;
use App\Models\ForumThread;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizOption;
use App\Models\QuizQuestion;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSampleSeeder extends Seeder
{
    public function run(): void
    {
        $lecturer = User::where('identity_number', 'DSN1001')->first();
        $student1 = User::where('identity_number', '25101152630136')->first();
        $student2 = User::where('identity_number', '25101152630137')->first();

        if (! $lecturer) {
            return;
        }

        $webCategory = Category::where('name', 'Rekayasa Perangkat Lunak & Web')->first();

        $course = Course::updateOrCreate(
            ['code' => 'IF401'],
            [
                'category_id' => $webCategory?->id,
                'lecturer_id' => $lecturer->id,
                'title' => 'Pemrograman Web Lanjut',
                'description' => 'Pembelajaran pengembangan aplikasi web terstruktur menggunakan PHP, Laravel, Livewire, dan basis data relasional.',
                'semester' => 'Ganjil',
                'academic_year' => '2026/2027',
                'status' => CourseStatus::PUBLISHED,
            ]
        );

        foreach (array_filter([$student1, $student2]) as $student) {
            Enrollment::updateOrCreate(
                [
                    'course_id' => $course->id,
                    'student_id' => $student->id,
                ],
                [
                    'status' => EnrollmentStatus::ACTIVE,
                    'enrolled_at' => now(),
                ]
            );
        }

        $section = CourseSection::updateOrCreate(
            [
                'course_id' => $course->id,
                'meeting_no' => 1,
            ],
            [
                'title' => 'Pertemuan 1: Pengenalan Arsitektur & Routing',
                'description' => 'Memahami alur request-response, struktur folder, dan migrasi basis data.',
                'sort_order' => 1,
                'is_published' => true,
            ]
        );

        Material::updateOrCreate(
            [
                'course_id' => $course->id,
                'section_id' => $section->id,
                'title' => 'Catatan Kuliah: Alur Aplikasi Web Modern',
            ],
            [
                'type' => MaterialType::TEXT,
                'content' => 'Setiap permintaan HTTP melewati lapisan routing, validasi, logika bisnis/komponen, serta penyimpanan data relasional.',
                'sort_order' => 1,
                'is_published' => true,
            ]
        );

        Assignment::updateOrCreate(
            [
                'course_id' => $course->id,
                'section_id' => $section->id,
                'title' => 'Tugas 1: Perancangan Skema & Relasi Entitas',
            ],
            [
                'description' => 'Buat diagram relasi entitas serta dokumentasi singkat aturan foreign key pada modul utama.',
                'due_at' => now()->addDays(7),
                'max_score' => 100.00,
                'allow_late' => true,
                'is_published' => true,
            ]
        );

        $quiz = Quiz::updateOrCreate(
            [
                'course_id' => $course->id,
                'section_id' => $section->id,
                'title' => 'Kuis 1: Konsep Dasar & Basis Data',
            ],
            [
                'description' => 'Kuis singkat evaluasi pemahaman pertemuan pertama.',
                'duration_minutes' => 15,
                'max_attempts' => 2,
                'passing_score' => 70.00,
                'shuffle_questions' => false,
                'show_result_immediately' => true,
                'is_published' => true,
            ]
        );

        $question = QuizQuestion::updateOrCreate(
            [
                'quiz_id' => $quiz->id,
                'sort_order' => 1,
            ],
            [
                'type' => QuizQuestionType::MULTIPLE_CHOICE,
                'question_text' => 'Apa fungsi utama foreign key dengan aturan ON DELETE CASCADE pada relasi anak?',
                'points' => 100.00,
            ]
        );

        $options = [
            [
                'option_text' => 'Menghapus otomatis baris anak yang berelasi ketika baris induk dihapus',
                'is_correct' => true,
                'sort_order' => 1,
            ],
            [
                'option_text' => 'Mengubah tipe data kolom utama menjadi teks',
                'is_correct' => false,
                'sort_order' => 2,
            ],
            [
                'option_text' => 'Menonaktifkan indeks pada tabel induk',
                'is_correct' => false,
                'sort_order' => 3,
            ],
        ];

        foreach ($options as $opt) {
            QuizOption::updateOrCreate(
                [
                    'question_id' => $question->id,
                    'sort_order' => $opt['sort_order'],
                ],
                [
                    'option_text' => $opt['option_text'],
                    'is_correct' => $opt['is_correct'],
                ]
            );
        }

        $thread = ForumThread::updateOrCreate(
            [
                'course_id' => $course->id,
                'author_id' => $lecturer->id,
                'title' => 'Diskusi Pertemuan 1 & Tanya Jawab',
            ],
            [
                'body' => 'Silakan ajukan pertanyaan terkait materi Pertemuan 1 atau kendala teknis di thread ini.',
                'is_pinned' => true,
                'is_locked' => false,
                'last_replied_at' => now(),
            ]
        );

        if ($student1) {
            ForumReply::firstOrCreate(
                [
                    'thread_id' => $thread->id,
                    'author_id' => $student1->id,
                    'body' => 'Terima kasih Pak, materinya sudah jelas dan siap dikerjakan untuk Tugas 1.',
                ],
                [
                    'is_answer' => false,
                ]
            );
        }
    }
}