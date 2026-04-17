<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\StudentRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class StudentController extends Controller
{
    protected $studentRepository;

    public function __construct(StudentRepositoryInterface $studentRepository)
    {
        // Bài 6: Inject Repository qua constructor
        $this->studentRepository = $studentRepository;
    }

    /**
     * GET /api/students
     * Lấy danh sách tất cả sinh viên
     */
    public function index()
    {
        try {
            $students = $this->studentRepository->all();
            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách sinh viên thành công',
                'data' => $students
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * POST /api/students
     * Tạo sinh viên mới
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'student_name' => 'required|string|max:255',
                'class_id' => 'required|integer|exists:classrooms,id',
                'active' => 'sometimes|boolean'
            ]);

            $student = $this->studentRepository->create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Tạo sinh viên thành công',
                'data' => $student
            ], Response::HTTP_CREATED);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi xác thực',
                'errors' => $e->errors()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * GET /api/students/{id}
     * Lấy thông tin sinh viên
     */
    public function show($id)
    {
        try {
            $student = $this->studentRepository->find($id);

            return response()->json([
                'success' => true,
                'message' => 'Lấy thông tin sinh viên thành công',
                'data' => $student
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sinh viên không tồn tại'
            ], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * PUT /api/students/{id}
     * Cập nhật thông tin sinh viên
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'student_name' => 'sometimes|string|max:255',
                'class_id' => 'sometimes|integer|exists:classrooms,id',
                'active' => 'sometimes|boolean'
            ]);

            $student = $this->studentRepository->update($id, $validated);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật sinh viên thành công',
                'data' => $student
            ], Response::HTTP_OK);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi xác thực',
                'errors' => $e->errors()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * DELETE /api/students/{id}
     * Xóa sinh viên
     */
    public function destroy($id)
    {
        try {
            $this->studentRepository->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Xóa sinh viên thành công'
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * GET /api/students/class/{classId}
     * Lấy danh sách sinh viên theo lớp (Bài 4 - Câu 1)
     */
    public function getByClass($classId)
    {
        try {
            $students = $this->studentRepository->studentsByClass($classId);

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách sinh viên theo lớp thành công',
                'data' => $students
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * GET /api/students/{id}/subjects
     * Lấy tất cả môn học mà sinh viên đã đăng ký (Bài 4 - Câu 2)
     */
    public function getRegisteredSubjects($id)
    {
        try {
            $subjects = $this->studentRepository->getRegisteredSubjects($id);

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách môn học thành công',
                'data' => $subjects
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * GET /api/students/{id}/subjects/count
     * Lấy danh sách sinh viên kèm số lượng môn đăng ký (Bài 4 - Câu 4)
     */
    public function getStudentsWithSubjectCount()
    {
        try {
            $students = $this->studentRepository->getStudentsWithSubjectCount();

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách sinh viên kèm số lượng môn thành công',
                'data' => $students
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * GET /api/students/statistics/by-class
     * Đếm số sinh viên theo từng lớp (Bài 4 - Câu 3)
     */
    public function countByClass()
    {
        try {
            $statistics = $this->studentRepository->countByClass();

            return response()->json([
                'success' => true,
                'message' => 'Lấy thống kê sinh viên theo lớp thành công',
                'data' => $statistics
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * POST /api/students/{id}/register-subject/{subjectId}
     * Đăng ký môn học cho sinh viên
     */
    public function registerSubject(Request $request, $id, $subjectId)
    {
        try {
            $validated = $request->validate([
                'score' => 'nullable|numeric|min:0|max:10'
            ]);

            $this->studentRepository->registerSubject(
                $id,
                $subjectId,
                $validated['score'] ?? null
            );

            return response()->json([
                'success' => true,
                'message' => 'Đăng ký môn học thành công'
            ], Response::HTTP_CREATED);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi xác thực',
                'errors' => $e->errors()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * DELETE /api/students/{id}/subjects/{subjectId}
     * Hủy đăng ký môn học
     */
    public function unregisterSubject($id, $subjectId)
    {
        try {
            $this->studentRepository->unregisterSubject($id, $subjectId);

            return response()->json([
                'success' => true,
                'message' => 'Hủy đăng ký môn học thành công'
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * PUT /api/students/{id}/subjects/{subjectId}/score
     * Cập nhật điểm môn học
     */
    public function updateSubjectScore(Request $request, $id, $subjectId)
    {
        try {
            $validated = $request->validate([
                'score' => 'required|numeric|min:0|max:10'
            ]);

            $this->studentRepository->updateSubjectScore($id, $subjectId, $validated['score']);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật điểm thành công'
            ], Response::HTTP_OK);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi xác thực',
                'errors' => $e->errors()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * GET /api/students/scope/active
     * Lấy danh sách sinh viên active (Bài 5 - Local Scope)
     */
    public function getActiveStudents()
    {
        try {
            // Sử dụng local scope từ Student Model
            $students = \App\Models\Student::active()->get();

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách sinh viên active thành công',
                'data' => $students
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
