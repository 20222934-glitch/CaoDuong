<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Classroom;
use App\Models\Subject;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class QueryController extends Controller
{
    // 1. Lấy danh sách sinh viên thuộc lớp "CNTT1"
    public function getStudentsByClassCNTT1()
    {
        echo "===== 1. Sinh viên lớp CNTT1 =====\n\n";

        // Cách 1: Dùng Eloquent (Khuyến khích)
        $students = Student::whereHas('classroom', function ($query) {
            $query->where('class_name', 'CNTT1');
        })->get();

        echo "Cách 1 - Eloquent:\n";
        foreach ($students as $student) {
            echo "- {$student->student_name} (Lớp: {$student->classroom->class_name})\n";
        }

        // Cách 2: Dùng Query Builder
        $students2 = DB::table('students')
            ->join('classrooms', 'students.class_id', '=', 'classrooms.id')
            ->where('classrooms.class_name', 'CNTT1')
            ->select('students.*', 'classrooms.class_name')
            ->get();

        echo "\nCách 2 - Query Builder:\n";
        foreach ($students2 as $student) {
            echo "- {$student->student_name} (Lớp: {$student->class_name})\n";
        }

        return $students;
    }

    // 2. Lấy tất cả môn học mà sinh viên id = 5 đã đăng ký
    public function getSubjectsOfStudent($id = 5)
    {
        echo "===== 2. Môn học của sinh viên ID = {$id} =====\n\n";

        // Cách 1: Dùng Eloquent
        $student = Student::find($id);
        if (!$student) {
            echo "Không tìm thấy sinh viên ID: {$id}\n";
            return null;
        }

        echo "Sinh viên: {$student->student_name}\n";
        echo "Các môn đã đăng ký:\n";

        foreach ($student->subjects as $subject) {
            echo "- {$subject->subject_name} (Đăng ký lúc: {$subject->pivot->registered_at})\n";
        }

        // Cách 2: Dùng Query Builder
        $subjects2 = DB::table('subjects')
            ->join('student_subject', 'subjects.id', '=', 'student_subject.subject_id')
            ->where('student_subject.student_id', $id)
            ->select('subjects.*', 'student_subject.registered_at')
            ->get();

        echo "\nCách 2 - Query Builder:\n";
        foreach ($subjects2 as $subject) {
            echo "- {$subject->subject_name}\n";
        }

        return $student->subjects;
    }

    // 3. Đếm số sinh viên theo từng lớp
    public function countStudentsByClass()
    {
        echo "===== 3. Số lượng sinh viên theo từng lớp =====\n\n";

        // Cách 1: Dùng Eloquent withCount
        $classrooms = Classroom::withCount('students')->get();

        echo "Cách 1 - Eloquent withCount:\n";
        foreach ($classrooms as $classroom) {
            echo "- Lớp {$classroom->class_name}: {$classroom->students_count} sinh viên\n";
        }

        // Cách 2: Dùng Query Builder với GROUP BY
        $counts = DB::table('classrooms')
            ->leftJoin('students', 'classrooms.id', '=', 'students.class_id')
            ->select('classrooms.id', 'classrooms.class_name', DB::raw('COUNT(students.id) as total_students'))
            ->groupBy('classrooms.id', 'classrooms.class_name')
            ->get();

        echo "\nCách 2 - Query Builder:\n";
        foreach ($counts as $class) {
            echo "- Lớp {$class->class_name}: {$class->total_students} sinh viên\n";
        }

        return $classrooms;
    }

    // 4. Lấy danh sách sinh viên kèm số lượng môn đăng ký
    public function getStudentsWithSubjectCount()
    {
        echo "===== 4. Sinh viên và số lượng môn đã đăng ký =====\n\n";

        // Cách 1: Dùng Eloquent withCount
        $students = Student::withCount('subjects')->get();

        echo "Cách 1 - Eloquent withCount:\n";
        foreach ($students as $student) {
            echo "- {$student->student_name}: {$student->subjects_count} môn\n";
        }

        // Cách 2: Dùng Query Builder với LEFT JOIN
        $students2 = DB::table('students')
            ->leftJoin('student_subject', 'students.id', '=', 'student_subject.student_id')
            ->select(
                'students.id',
                'students.student_name',
                DB::raw('COUNT(student_subject.subject_id) as subjects_count')
            )
            ->groupBy('students.id', 'students.student_name')
            ->orderBy('subjects_count', 'DESC')
            ->get();

        echo "\nCách 2 - Query Builder:\n";
        foreach ($students2 as $student) {
            echo "- {$student->student_name}: {$student->subjects_count} môn\n";
        }

        return $students;
    }

    // Method tổng hợp để test tất cả
    public function testAllQueries()
    {
        echo "\n========== BÀI TẬP 4: QUERY BUILDER & ELOQUENT ==========\n\n";

        $this->getStudentsByClassCNTT1();
        echo "\n" . str_repeat('-', 50) . "\n\n";

        $this->getSubjectsOfStudent(1);
        echo "\n" . str_repeat('-', 50) . "\n\n";

        $this->countStudentsByClass();
        echo "\n" . str_repeat('-', 50) . "\n\n";

        $this->getStudentsWithSubjectCount();

        return response()->json(['message' => 'Xem kết quả trong terminal']);
    }
}
