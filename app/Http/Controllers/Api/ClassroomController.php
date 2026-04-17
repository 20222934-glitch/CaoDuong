<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class ClassroomController extends Controller
{
    /**
     * GET /api/classrooms
     * Lấy danh sách tất cả lớp học
     */
    public function index()
    {
        try {
            $classrooms = Classroom::with('students')->get();

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách lớp học thành công',
                'data' => $classrooms
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * POST /api/classrooms
     * Tạo lớp học mới
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'class_name' => 'required|string|max:255|unique:classrooms'
            ]);

            $classroom = Classroom::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Tạo lớp học thành công',
                'data' => $classroom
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
     * GET /api/classrooms/{id}
     * Lấy thông tin lớp học
     */
    public function show($id)
    {
        try {
            $classroom = Classroom::with('students')->findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Lấy thông tin lớp học thành công',
                'data' => $classroom
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lớp học không tồn tại'
            ], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * PUT /api/classrooms/{id}
     * Cập nhật lớp học
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'class_name' => 'sometimes|string|max:255|unique:classrooms,class_name,' . $id
            ]);

            $classroom = Classroom::findOrFail($id);
            $classroom->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật lớp học thành công',
                'data' => $classroom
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
     * DELETE /api/classrooms/{id}
     * Xóa lớp học
     */
    public function destroy($id)
    {
        try {
            Classroom::findOrFail($id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Xóa lớp học thành công'
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * GET /api/classrooms/{id}/students
     * Lấy danh sách sinh viên trong lớp học
     */
    public function getStudents($id)
    {
        try {
            $classroom = Classroom::findOrFail($id);
            $students = $classroom->students()->get();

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
