@extends('layouts.app')

@section('title', 'Bài 7: REST API Full Module')

@section('content')
<div class="breadcrumb">
    <a href="/">Trang chủ</a>
    <span>/</span>
    <span>Bài 7: REST API</span>
</div>

<h1>🌐 Bài 7: REST API - Full Management Module</h1>
<p class="subtitle">API hoàn chỉnh để quản lý Sinh viên - Lớp - Môn học</p>

<div class="highlight-box">
    <h3>🎯 Yêu cầu</h3>
    <ul>
        <li>Tạo API quản lý sinh viên (CRUD + Advanced)</li>
        <li>Toàn bộ API bắt buộc dùng Repository Pattern</li>
        <li>Trả về JSON chuẩn REST</li>
        <li>Xử lý lỗi & validation</li>
    </ul>
</div>

<h2>📡 API Base URL</h2>

<div class="alert alert-info">
    <strong>Base URL:</strong> <code>http://127.0.0.1:8000/api</code>
</div>

<h2>📚 CLASSROOMS API</h2>

<table>
    <thead>
        <tr>
            <th>Method</th>
            <th>URL</th>
            <th>Mô tả</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><span class="tag" style="background: #2196f3;">GET</span></td>
            <td><code>/api/classrooms</code></td>
            <td>Lấy tất cả lớp</td>
            <td>200</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #4caf50;">POST</span></td>
            <td><code>/api/classrooms</code></td>
            <td>Tạo lớp mới</td>
            <td>201</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #2196f3;">GET</span></td>
            <td><code>/api/classrooms/{id}</code></td>
            <td>Lấy chi tiết lớp</td>
            <td>200</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #ff9800;">PUT</span></td>
            <td><code>/api/classrooms/{id}</code></td>
            <td>Cập nhật lớp</td>
            <td>200</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #f44336;">DELETE</span></td>
            <td><code>/api/classrooms/{id}</code></td>
            <td>Xóa lớp</td>
            <td>200</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #2196f3;">GET</span></td>
            <td><code>/api/classrooms/{id}/students</code></td>
            <td>Lấy sinh viên trong lớp</td>
            <td>200</td>
        </tr>
    </tbody>
</table>

<h2>📚 SUBJECTS API</h2>

<table>
    <thead>
        <tr>
            <th>Method</th>
            <th>URL</th>
            <th>Mô tả</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><span class="tag" style="background: #2196f3;">GET</span></td>
            <td><code>/api/subjects</code></td>
            <td>Lấy tất cả môn</td>
            <td>200</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #4caf50;">POST</span></td>
            <td><code>/api/subjects</code></td>
            <td>Tạo môn mới</td>
            <td>201</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #2196f3;">GET</span></td>
            <td><code>/api/subjects/{id}</code></td>
            <td>Lấy chi tiết môn</td>
            <td>200</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #ff9800;">PUT</span></td>
            <td><code>/api/subjects/{id}</code></td>
            <td>Cập nhật môn</td>
            <td>200</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #f44336;">DELETE</span></td>
            <td><code>/api/subjects/{id}</code></td>
            <td>Xóa môn</td>
            <td>200</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #2196f3;">GET</span></td>
            <td><code>/api/subjects/{id}/students</code></td>
            <td>Lấy sinh viên của môn</td>
            <td>200</td>
        </tr>
    </tbody>
</table>

<h2>👥 STUDENTS API (Repository Pattern)</h2>

<table>
    <thead>
        <tr>
            <th>Method</th>
            <th>URL</th>
            <th>Mô tả</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><span class="tag" style="background: #2196f3;">GET</span></td>
            <td><code>/api/students</code></td>
            <td>Lấy tất cả sinh viên</td>
            <td>200</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #4caf50;">POST</span></td>
            <td><code>/api/students</code></td>
            <td>Tạo sinh viên mới</td>
            <td>201</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #2196f3;">GET</span></td>
            <td><code>/api/students/{id}</code></td>
            <td>Lấy chi tiết sinh viên</td>
            <td>200</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #ff9800;">PUT</span></td>
            <td><code>/api/students/{id}</code></td>
            <td>Cập nhật sinh viên</td>
            <td>200</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #f44336;">DELETE</span></td>
            <td><code>/api/students/{id}</code></td>
            <td>Xóa sinh viên</td>
            <td>200</td>
        </tr>
    </tbody>
</table>

<h2>🔍 ADVANCED QUERIES (Bài 4 + Repository)</h2>

<table>
    <thead>
        <tr>
            <th>Method</th>
            <th>URL</th>
            <th>Mô tả</th>
            <th>Bài</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><span class="tag" style="background: #2196f3;">GET</span></td>
            <td><code>/api/students/class/{classId}</code></td>
            <td>Sinh viên theo lớp</td>
            <td>Bài 4-1</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #2196f3;">GET</span></td>
            <td><code>/api/students/{id}/subjects</code></td>
            <td>Môn của sinh viên</td>
            <td>Bài 4-2</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #2196f3;">GET</span></td>
            <td><code>/api/students/statistics/by-class</code></td>
            <td>Thống kê sinh viên/lớp</td>
            <td>Bài 4-3</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #2196f3;">GET</span></td>
            <td><code>/api/students-with-subject-count</code></td>
            <td>Sinh viên + số môn</td>
            <td>Bài 4-4</td>
        </tr>
    </tbody>
</table>

<h2>🔗 SUBJECT REGISTRATION</h2>

<table>
    <thead>
        <tr>
            <th>Method</th>
            <th>URL</th>
            <th>Mô tả</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><span class="tag" style="background: #4caf50;">POST</span></td>
            <td><code>/api/students/{id}/register-subject/{subjectId}</code></td>
            <td>Đăng ký môn học</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #f44336;">DELETE</span></td>
            <td><code>/api/students/{id}/subjects/{subjectId}</code></td>
            <td>Hủy đăng ký môn</td>
        </tr>
        <tr>
            <td><span class="tag" style="background: #ff9800;">PUT</span></td>
            <td><code>/api/students/{id}/subjects/{subjectId}/score</code></td>
            <td>Cập nhật điểm</td>
        </tr>
    </tbody>
</table>

<h2>📌 SCOPES (Bài 5)</h2>

<table>
    <thead>
        <tr>
            <th>Method</th>
            <th>URL</th>
            <th>Mô tả</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><span class="tag" style="background: #2196f3;">GET</span></td>
            <td><code>/api/students/scope/active</code></td>
            <td>Sinh viên active (Local Scope)</td>
        </tr>
    </tbody>
</table>

<h2>📝 Response Format</h2>

<div class="card">
    <div class="card-title">✅ Success Response</div>
    <pre><code class="language-json">{
    "success": true,
    "message": "Lấy danh sách sinh viên thành công",
    "data": [
        {
            "id": 1,
            "student_name": "Nguyễn Văn A",
            "class_id": 1,
            "active": true,
            "classroom": {
                "id": 1,
                "class_name": "CNTT1"
            },
            "subjects": [
                {
                    "id": 1,
                    "subject_name": "Toán",
                    "pivot": {
                        "score": 8.5,
                        "registered_at": "2026-04-17T10:00:00"
                    }
                }
            ]
        }
    ]
}</code></pre>
</div>

<div class="card">
    <div class="card-title">❌ Error Response</div>
    <pre><code class="language-json">{
    "success": false,
    "message": "Lỗi xác thực",
    "errors": {
        "student_name": ["Trường student_name là bắt buộc"],
        "class_id": ["class_id phải là ID lớp hợp lệ"]
    }
}</code></pre>
</div>

<h2>🧪 Ví dụ sử dụng cURL</h2>

<div class="card">
    <div class="card-title">Lấy tất cả sinh viên</div>
    <pre><code class="language-bash">curl http://127.0.0.1:8000/api/students</code></pre>
</div>

<div class="card">
    <div class="card-title">Tạo sinh viên mới</div>
    <pre><code class="language-bash">curl -X POST http://127.0.0.1:8000/api/students \
  -H "Content-Type: application/json" \
  -d '{
    "student_name": "Nguyễn Văn A",
    "class_id": 1,
    "active": true
  }'</code></pre>
</div>

<div class="card">
    <div class="card-title">Đăng ký môn học</div>
    <pre><code class="language-bash">curl -X POST http://127.0.0.1:8000/api/students/1/register-subject/1 \
  -H "Content-Type: application/json" \
  -d '{"score": null}'</code></pre>
</div>

<div class="card">
    <div class="card-title">Cập nhật điểm</div>
    <pre><code class="language-bash">curl -X PUT http://127.0.0.1:8000/api/students/1/subjects/1/score \
  -H "Content-Type: application/json" \
  -d '{"score": 8.5}'</code></pre>
</div>

<h2>✅ Kết quả</h2>

<div class="card">
    <div class="card-title">Đã hoàn thành</div>
    <ul>
        <li>✅ API CRUD cho Classrooms</li>
        <li>✅ API CRUD cho Subjects</li>
        <li>✅ API CRUD cho Students (Repository Pattern)</li>
        <li>✅ Advanced Queries (Bài 4) - 4 endpoints</li>
        <li>✅ Subject Registration (đăng ký, hủy, cập nhật điểm)</li>
        <li>✅ Scopes (Bài 5) - Active students</li>
        <li>✅ Response JSON chuẩn REST</li>
        <li>✅ Error handling & Validation</li>
    </ul>
</div>

<div class="btn-group">
    <a href="/bai6" class="btn btn-secondary">← Bài 6: Repository</a>
    <a href="/" class="btn btn-success">✓ Hoàn thành!</a>
</div>

@endsection
