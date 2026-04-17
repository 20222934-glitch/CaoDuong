<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Classroom;
use App\Models\Subject;
use App\Repositories\StudentRepositoryInterface;
use Illuminate\Support\Facades\DB;

/**
 * ========== BÀI TẬP CHƯƠNG 4: QUẢN LÝ SINH VIÊN ==========
 * 
 * Tệp này chứa các ví dụ minh họa cho tất cả các bài tập
 * 
 * Bài 1: ERD (không implement - vẽ tay)
 * Bài 2: Migrations & Models ✓ (xem: database/migrations, app/Models)
 * Bài 3: Eloquent Relationships ✓ (xem: app/Models)
 * Bài 4: Query Builder & Eloquent ✓ (xem: QueryController)
 * Bài 5: Local & Global Scopes ✓ (xem: app/Models/Student)
 * Bài 6: Repository Pattern ✓ (xem: app/Repositories)
 * Bài 7: Full REST API ✓ (xem: routes/api.php, app/Http/Controllers/Api)
 */

class ExampleController extends Controller
{
    protected $studentRepository;

    public function __construct(StudentRepositoryInterface $studentRepository)
    {
        $this->studentRepository = $studentRepository;
    }

    /**
     * ========== BÀI 2: MIGRATIONS & MODELS ==========
     * 
     * ✓ Migration cho Classroom: database/migrations/2026_04_17_033311_create_classrooms_table.php
     * ✓ Migration cho Student: database/migrations/2026_04_17_033312_create_students_table.php
     *   - Có: foreignId('class_id')->constrained()->cascadeOnDelete()
     * ✓ Migration cho Subject: database/migrations/2026_04_17_033312_create_subjects_table.php
     * ✓ Migration cho Pivot: database/migrations/2026_04_17_033313_create_student_subject_table.php
     *   - Có: student_id, subject_id, score (nullable), registered_at
     */
    public function showMigrations()
    {
        echo "========== BÀI 2: MIGRATIONS & MODELS ==========\n\n";
        echo "✓ Tất cả migrations đã được tạo tại: database/migrations/\n";
        echo "✓ Các Foreign Keys và Cascade Delete đã được cấu hình\n";
    }

    /**
     * ========== BÀI 3: ELOQUENT RELATIONSHIPS ==========
     * 
     * Classroom --(1)-- Student
     * public function students() { return $this->hasMany(Student::class); }
     * 
     * Student --(n)-- Subject
     * public function subjects() { return $this->belongsToMany(Subject::class, 'student_subject')
     *     ->withPivot(['score', 'registered_at']); }
     * 
     * Subject --(n)-- Student
     * public function students() { return $this->belongsToMany(Student::class, 'student_subject')
     *     ->withPivot(['score', 'registered_at']); }
     */
    public function showRelationships()
    {
        echo "========== BÀI 3: ELOQUENT RELATIONSHIPS ==========\n\n";

        // Ví dụ 1: Lấy sinh viên của lớp
        $classroom = Classroom::first();
        if ($classroom) {
            echo "Lớp: {$classroom->class_name}\n";
            echo "Sinh viên:\n";
            foreach ($classroom->students as $student) {
                echo "  - {$student->student_name}\n";
            }
        }

        echo "\n";

        // Ví dụ 2: Lấy môn học của sinh viên
        $student = Student::first();
        if ($student) {
            echo "Sinh viên: {$student->student_name}\n";
            echo "Môn đăng ký:\n";
            foreach ($student->subjects as $subject) {
                echo "  - {$subject->subject_name} (Điểm: {$subject->pivot->score})\n";
            }
        }
    }

    /**
     * ========== BÀI 4: QUERY BUILDER & ELOQUENT ==========
     */
    public function showQueries()
    {
        echo "========== BÀI 4: QUERY BUILDER & ELOQUENT ==========\n\n";

        // 1. Lấy sinh viên thuộc lớp "CNTT1"
        echo "1. Sinh viên lớp CNTT1:\n";
        $students = Student::whereHas('classroom', function ($query) {
            $query->where('class_name', 'CNTT1');
        })->get();
        foreach ($students as $student) {
            echo "  - {$student->student_name}\n";
        }

        echo "\n";

        // 2. Lấy môn học mà sinh viên ID=1 đã đăng ký
        echo "2. Môn học của sinh viên ID=1:\n";
        $student = Student::find(1);
        if ($student) {
            foreach ($student->subjects as $subject) {
                echo "  - {$subject->subject_name}\n";
            }
        }

        echo "\n";

        // 3. Đếm sinh viên theo lớp
        echo "3. Số sinh viên theo lớp:\n";
        $counts = Classroom::withCount('students')->get();
        foreach ($counts as $classroom) {
            echo "  - {$classroom->class_name}: {$classroom->students_count} sinh viên\n";
        }

        echo "\n";

        // 4. Sinh viên kèm số lượng môn
        echo "4. Sinh viên kèm số lượng môn:\n";
        $students = Student::leftJoin('student_subject', 'students.id', '=', 'student_subject.student_id')
            ->select('students.id', 'students.student_name',
                DB::raw('COUNT(student_subject.subject_id) as subject_count'))
            ->groupBy('students.id', 'students.student_name')
            ->get();
        foreach ($students as $student) {
            echo "  - {$student->student_name}: {$student->subject_count} môn\n";
        }
    }

    /**
     * ========== BÀI 5: LOCAL SCOPE & GLOBAL SCOPE ==========
     * 
     * Local Scope:
     * public function scopeActive($query) {
     *     return $query->where('active', true);
     * }
     * Sử dụng: Student::active()->get()
     * 
     * Global Scope:
     * protected static function booted() {
     *     static::addGlobalScope('orderByName', function (Builder $builder) {
     *         $builder->orderBy('student_name', 'asc');
     *     });
     * }
     * Tự động sắp xếp theo tên tăng dần
     */
    public function showScopes()
    {
        echo "========== BÀI 5: LOCAL & GLOBAL SCOPES ==========\n\n";

        // Local Scope
        echo "Local Scope - Sinh viên active:\n";
        $activeStudents = Student::active()->get();
        foreach ($activeStudents as $student) {
            echo "  - {$student->student_name} (Active: " . ($student->active ? 'Yes' : 'No') . ")\n";
        }

        echo "\n";

        // Global Scope - Tự động sắp xếp theo tên
        echo "Global Scope - Tất cả sinh viên (sắp xếp theo tên):\n";
        $allStudents = Student::all(); // Tự động sắp xếp theo tên
        foreach ($allStudents as $student) {
            echo "  - {$student->student_name}\n";
        }
    }

    /**
     * ========== BÀI 6: REPOSITORY PATTERN ==========
     * 
     * ✓ Interface: app/Repositories/StudentRepositoryInterface.php
     * ✓ Implementation: app/Repositories/StudentRepository.php
     * ✓ Binding: app/Providers/AppServiceProvider.php
     * 
     * Cách sử dụng:
     * public function __construct(StudentRepositoryInterface $repository) {
     *     $this->repository = $repository;
     * }
     */
    public function showRepository()
    {
        echo "========== BÀI 6: REPOSITORY PATTERN ==========\n\n";

        // Ví dụ 1: Lấy tất cả sinh viên
        echo "1. Tất cả sinh viên:\n";
        $students = $this->studentRepository->all();
        foreach ($students as $student) {
            echo "  - {$student->student_name}\n";
        }

        echo "\n";

        // Ví dụ 2: Sinh viên theo lớp
        echo "2. Sinh viên theo lớp:\n";
        $studentsByClass = $this->studentRepository->studentsByClass(1);
        foreach ($studentsByClass as $student) {
            echo "  - {$student->student_name}\n";
        }

        echo "\n";

        // Ví dụ 3: Thống kê theo lớp
        echo "3. Thống kê sinh viên theo lớp:\n";
        $statistics = $this->studentRepository->countByClass();
        foreach ($statistics as $stat) {
            echo "  - {$stat->classroom->class_name}: {$stat->student_count} sinh viên\n";
        }
    }

    /**
     * ========== BÀI 7: FULL REST API ==========
     * 
     * API Endpoints:
     * 
     * === CLASSROOMS ===
     * GET    /api/classrooms              - Lấy tất cả lớp
     * POST   /api/classrooms              - Tạo lớp mới
     * GET    /api/classrooms/{id}         - Lấy thông tin lớp
     * PUT    /api/classrooms/{id}         - Cập nhật lớp
     * DELETE /api/classrooms/{id}         - Xóa lớp
     * GET    /api/classrooms/{id}/students - Lấy sinh viên trong lớp
     * 
     * === SUBJECTS ===
     * GET    /api/subjects                - Lấy tất cả môn
     * POST   /api/subjects                - Tạo môn mới
     * GET    /api/subjects/{id}           - Lấy thông tin môn
     * PUT    /api/subjects/{id}           - Cập nhật môn
     * DELETE /api/subjects/{id}           - Xóa môn
     * GET    /api/subjects/{id}/students  - Lấy sinh viên của môn
     * 
     * === STUDENTS (Repository Pattern) ===
     * GET    /api/students                - Lấy tất cả sinh viên
     * POST   /api/students                - Tạo sinh viên mới
     * GET    /api/students/{id}           - Lấy sinh viên
     * PUT    /api/students/{id}           - Cập nhật sinh viên
     * DELETE /api/students/{id}           - Xóa sinh viên
     * 
     * === ADVANCED QUERIES (từ Bài 4) ===
     * GET    /api/students/class/{classId}         - Sinh viên theo lớp
     * GET    /api/students/{id}/subjects           - Môn của sinh viên
     * GET    /api/students/statistics/by-class     - Thống kê theo lớp
     * GET    /api/students-with-subject-count      - Sinh viên + số môn
     * 
     * === SUBJECT REGISTRATION ===
     * POST   /api/students/{id}/register-subject/{subjectId}        - Đăng ký môn
     * DELETE /api/students/{id}/subjects/{subjectId}                - Hủy đăng ký
     * PUT    /api/students/{id}/subjects/{subjectId}/score          - Cập nhật điểm
     * 
     * === SCOPES (từ Bài 5) ===
     * GET    /api/students/scope/active   - Lấy sinh viên active
     * 
     * Tất cả API responses theo chuẩn REST:
     * {
     *     "success": true/false,
     *     "message": "...",
     *     "data": {...},
     *     "errors": {...}
     * }
     */
    public function showApiDocumentation()
    {
        echo "========== BÀI 7: FULL REST API ==========\n\n";
        echo "Xem: routes/api.php\n";
        echo "Controllers: app/Http/Controllers/Api/\n";
        echo "\nAPI Endpoints:\n";
        echo "  - /api/classrooms\n";
        echo "  - /api/subjects\n";
        echo "  - /api/students\n";
        echo "  - /api/students/{id}/subjects (Bài 4)\n";
        echo "  - /api/students/{id}/register-subject/{subjectId}\n";
        echo "  - /api/students/scope/active (Bài 5)\n";
    }

    /**
     * Show all examples
     */
    public function showAll()
    {
        echo "\n\n";
        echo str_repeat("=", 60) . "\n";
        echo "BÀI TẬP CHƯƠNG 4: QUẢN LÝ SINH VIÊN - TOÀN BỘ VÍ DỤ\n";
        echo str_repeat("=", 60) . "\n\n";

        $this->showMigrations();
        echo "\n" . str_repeat("-", 60) . "\n\n";

        $this->showRelationships();
        echo "\n" . str_repeat("-", 60) . "\n\n";

        $this->showQueries();
        echo "\n" . str_repeat("-", 60) . "\n\n";

        $this->showScopes();
        echo "\n" . str_repeat("-", 60) . "\n\n";

        $this->showRepository();
        echo "\n" . str_repeat("-", 60) . "\n\n";

        $this->showApiDocumentation();
        echo "\n\n";
    }
}
