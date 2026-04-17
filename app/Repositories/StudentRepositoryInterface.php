<?php

namespace App\Repositories;

interface StudentRepositoryInterface
{
    /**
     * Lấy tất cả sinh viên
     */
    public function all();

    /**
     * Lấy sinh viên theo ID
     */
    public function find($id);

    /**
     * Tạo sinh viên mới
     */
    public function create(array $data);

    /**
     * Cập nhật sinh viên
     */
    public function update($id, array $data);

    /**
     * Xóa sinh viên
     */
    public function delete($id);

    /**
     * Lấy sinh viên theo lớp
     */
    public function studentsByClass($classId);

    /**
     * Lấy danh sách sinh viên kèm số lượng môn đăng ký
     */
    public function getStudentsWithSubjectCount();

    /**
     * Đếm sinh viên theo từng lớp
     */
    public function countByClass();

    /**
     * Đăng ký môn học cho sinh viên
     */
    public function registerSubject($studentId, $subjectId, $score = null);

    /**
     * Lấy tất cả môn học mà sinh viên đã đăng ký
     */
    public function getRegisteredSubjects($studentId);

    /**
     * Hủy đăng ký môn học
     */
    public function unregisterSubject($studentId, $subjectId);

    /**
     * Cập nhật điểm môn học
     */
    public function updateSubjectScore($studentId, $subjectId, $score);
}
