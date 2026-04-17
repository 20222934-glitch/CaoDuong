<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class SubjectController extends Controller
{
    /**
     * GET /api/subjects
     * Lấy danh sách tất cả môn học
     */
    public function index()
    {
        try {
            $subjects = Subject::with('students')->get();

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách môn học thành công',
                'data' => $subjects
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * POST /api/subjects
     * Tạo môn học mới
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'subject_name' => 'required|string|max:255|unique:subjects'
            ]);

            $subject = Subject::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Tạo môn học thành công',
                'data' => $subject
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
     * GET /api/subjects/{id}
     * Lấy thông tin môn học
     */
    public function show($id)
    {
        try {
            $subject = Subject::with('students')->findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Lấy thông tin môn học thành công',
                'data' => $subject
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Môn học không tồn tại'
            ], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * PUT /api/subjects/{id}
     * Cập nhật môn học
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'subject_name' => 'sometimes|string|max:255|unique:subjects,subject_name,' . $id
            ]);

            $subject = Subject::findOrFail($id);
            $subject->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật môn học thành công',
                'data' => $subject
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
     * DELETE /api/subjects/{id}
     * Xóa môn học
     */
    public function destroy($id)
    {
        try {
            Subject::findOrFail($id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Xóa môn học thành công'
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * GET /api/subjects/{id}/students
     * Lấy danh sách sinh viên đăng ký môn học
     */
    public function getStudents($id)
    {
        try {
            $subject = Subject::findOrFail($id);
            $students = $subject->students()->get();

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
}
