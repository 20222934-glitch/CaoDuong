<?php

namespace App\Repositories;

use App\Models\Student;
use Illuminate\Support\Facades\DB;

class StudentRepository implements StudentRepositoryInterface
{
    /**
     * Lấy tất cả sinh viên
     */
    public function all()
    {
        return Student::with('classroom', 'subjects')->get();
    }

    /**
     * Lấy sinh viên theo ID
     */
    public function find($id)
    {
        return Student::with('classroom', 'subjects')->findOrFail($id);
    }

    /**
     * Tạo sinh viên mới
     */
    public function create(array $data)
    {
        return Student::create($data);
    }

    /**
     * Cập nhật sinh viên
     */
    public function update($id, array $data)
    {
        $student = Student::findOrFail($id);
        $student->update($data);
        return $student;
    }

    /**
     * Xóa sinh viên
     */
    public function delete($id)
    {
        return Student::destroy($id);
    }

    /**
     * Lấy sinh viên theo lớp có tên lớp (Bài 4 - Câu 1)
     * Ví dụ: studentsByClass('CNTT1')
     */
    public function studentsByClass($classId)
    {
        // Nếu truyền tên lớp, tìm class_id trước
        if (is_string($classId)) {
            $classroom = DB::table('classrooms')
                ->where('class_name', $classId)
                ->first();
            if (!$classroom) {
                return collect();
            }
            $classId = $classroom->id;
        }

        return Student::where('class_id', $classId)
            ->with('classroom')
            ->get();
    }

    /**
     * Lấy danh sách sinh viên kèm số lượng môn đăng ký (Bài 4 - Câu 4)
     * LEFT JOIN + groupBy
     */
    public function getStudentsWithSubjectCount()
    {
        return Student::leftJoin('student_subject', 'students.id', '=', 'student_subject.student_id')
            ->select('students.id', 'students.student_name', 'students.class_id',
                DB::raw('COUNT(student_subject.subject_id) as subject_count'))
            ->groupBy('students.id', 'students.student_name', 'students.class_id')
            ->with('classroom')
            ->get();
    }

    /**
     * Đếm sinh viên theo từng lớp (Bài 4 - Câu 3)
     */
    public function countByClass()
    {
        return Student::select('class_id', DB::raw('COUNT(*) as student_count'))
            ->with('classroom:id,class_name')
            ->groupBy('class_id')
            ->get();
    }

    /**
     * Đăng ký môn học cho sinh viên
     */
    public function registerSubject($studentId, $subjectId, $score = null)
    {
        $student = Student::findOrFail($studentId);
        
        // Kiểm tra xem đã đăng ký chưa
        if ($student->subjects()->where('subject_id', $subjectId)->exists()) {
            throw new \Exception('Sinh viên đã đăng ký môn học này');
        }

        return $student->subjects()->attach($subjectId, [
            'score' => $score,
            'registered_at' => now()
        ]);
    }

    /**
     * Lấy tất cả môn học mà sinh viên đã đăng ký (Bài 4 - Câu 2)
     */
    public function getRegisteredSubjects($studentId)
    {
        $student = Student::findOrFail($studentId);
        return $student->subjects()->get();
    }

    /**
     * Hủy đăng ký môn học
     */
    public function unregisterSubject($studentId, $subjectId)
    {
        $student = Student::findOrFail($studentId);
        return $student->subjects()->detach($subjectId);
    }

    /**
     * Cập nhật điểm môn học
     */
    public function updateSubjectScore($studentId, $subjectId, $score)
    {
        $student = Student::findOrFail($studentId);
        
        if (!$student->subjects()->where('subject_id', $subjectId)->exists()) {
            throw new \Exception('Sinh viên chưa đăng ký môn học này');
        }

        return $student->subjects()->updateExistingPivot($subjectId, [
            'score' => $score
        ]);
    }
}
