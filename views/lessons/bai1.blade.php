@extends('layouts.app')

@section('title', 'Bài 1: Vẽ ERD - Quản lý Sinh viên')

@section('content')
<div class="breadcrumb">
    <a href="/">Trang chủ</a>
    <span>/</span>
    <span>Bài 1: Vẽ ERD</span>
</div>

<h1>📊 Bài 1: Vẽ ERD (Entity Relationship Diagram)</h1>
<p class="subtitle">Mô hình quan hệ dữ liệu cho hệ thống Quản lý Sinh viên</p>

<div class="highlight-box">
    <h3>🎯 Yêu cầu</h3>
    <ul>
        <li>Vẽ đúng 3 loại quan hệ</li>
        <li>Ghi đúng PK (Primary Key) - FK (Foreign Key)</li>
        <li>Thể hiện attribute đầy đủ</li>
    </ul>
</div>

<h2>🏗️ Cấu trúc Database</h2>

<div class="grid">
    <div class="grid-item">
        <div class="grid-item-title">📋 Bảng: Classroom (Lớp học)</div>
        <table>
            <thead>
                <tr>
                    <th>Cột</th>
                    <th>Kiểu dữ liệu</th>
                    <th>Loại</th>
                    <th>Ghi chú</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>id</strong></td>
                    <td>BigInt</td>
                    <td><span class="tag tag-warning">PK</span></td>
                    <td>Khóa chính</td>
                </tr>
                <tr>
                    <td><strong>class_name</strong></td>
                    <td>String</td>
                    <td>-</td>
                    <td>Tên lớp (VD: CNTT1)</td>
                </tr>
                <tr>
                    <td><strong>created_at</strong></td>
                    <td>Timestamp</td>
                    <td>-</td>
                    <td>Ngày tạo</td>
                </tr>
                <tr>
                    <td><strong>updated_at</strong></td>
                    <td>Timestamp</td>
                    <td>-</td>
                    <td>Ngày cập nhật</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="grid-item">
        <div class="grid-item-title">👤 Bảng: Student (Sinh viên)</div>
        <table>
            <thead>
                <tr>
                    <th>Cột</th>
                    <th>Kiểu dữ liệu</th>
                    <th>Loại</th>
                    <th>Ghi chú</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>id</strong></td>
                    <td>BigInt</td>
                    <td><span class="tag tag-warning">PK</span></td>
                    <td>Khóa chính</td>
                </tr>
                <tr>
                    <td><strong>student_name</strong></td>
                    <td>String</td>
                    <td>-</td>
                    <td>Tên sinh viên</td>
                </tr>
                <tr>
                    <td><strong>class_id</strong></td>
                    <td>BigInt</td>
                    <td><span class="tag tag-info">FK</span></td>
                    <td>→ Classrooms.id</td>
                </tr>
                <tr>
                    <td><strong>active</strong></td>
                    <td>Boolean</td>
                    <td>-</td>
                    <td>Trạng thái active</td>
                </tr>
                <tr>
                    <td><strong>created_at</strong></td>
                    <td>Timestamp</td>
                    <td>-</td>
                    <td>Ngày tạo</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="grid-item">
        <div class="grid-item-title">📚 Bảng: Subject (Môn học)</div>
        <table>
            <thead>
                <tr>
                    <th>Cột</th>
                    <th>Kiểu dữ liệu</th>
                    <th>Loại</th>
                    <th>Ghi chú</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>id</strong></td>
                    <td>BigInt</td>
                    <td><span class="tag tag-warning">PK</span></td>
                    <td>Khóa chính</td>
                </tr>
                <tr>
                    <td><strong>subject_name</strong></td>
                    <td>String</td>
                    <td>-</td>
                    <td>Tên môn học</td>
                </tr>
                <tr>
                    <td><strong>created_at</strong></td>
                    <td>Timestamp</td>
                    <td>-</td>
                    <td>Ngày tạo</td>
                </tr>
                <tr>
                    <td><strong>updated_at</strong></td>
                    <td>Timestamp</td>
                    <td>-</td>
                    <td>Ngày cập nhật</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="grid-item">
        <div class="grid-item-title">🔗 Bảng: student_subject (Pivot)</div>
        <table>
            <thead>
                <tr>
                    <th>Cột</th>
                    <th>Kiểu dữ liệu</th>
                    <th>Loại</th>
                    <th>Ghi chú</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>id</strong></td>
                    <td>BigInt</td>
                    <td><span class="tag tag-warning">PK</span></td>
                    <td>Khóa chính</td>
                </tr>
                <tr>
                    <td><strong>student_id</strong></td>
                    <td>BigInt</td>
                    <td><span class="tag tag-info">FK</span></td>
                    <td>→ Students.id</td>
                </tr>
                <tr>
                    <td><strong>subject_id</strong></td>
                    <td>BigInt</td>
                    <td><span class="tag tag-info">FK</span></td>
                    <td>→ Subjects.id</td>
                </tr>
                <tr>
                    <td><strong>score</strong></td>
                    <td>Float</td>
                    <td>Nullable</td>
                    <td>Điểm số</td>
                </tr>
                <tr>
                    <td><strong>registered_at</strong></td>
                    <td>Timestamp</td>
                    <td>-</td>
                    <td>Thời gian đăng ký</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<h2>📐 Sơ đồ ERD (Mối quan hệ)</h2>

<div class="card">
    <div class="card-title">✏️ Mối quan hệ giữa các bảng</div>
    <p class="card-description">
        <strong>Xem sơ đồ:</strong>
    </p>
    <pre>
┌─────────────────────────┐
│       Classroom         │
├─────────────────────────┤
│ • id (PK)               │
│ • class_name            │
│ • created_at            │
└───────────┬─────────────┘
            │
            │ (1-n)
            │ class_id (FK)
            ↓
┌─────────────────────────┐
│        Student          │
├─────────────────────────┤
│ • id (PK)               │
│ • student_name          │
│ • class_id (FK)         │◄───Classroom
│ • active                │
│ • created_at            │
└───────────┬─────────────┘
            │
            │ (n-n)
            │ student_id (FK)
            ↓
┌─────────────────────────┐
│    student_subject      │ (Pivot Table)
├─────────────────────────┤
│ • id (PK)               │
│ • student_id (FK)       │◄───Student
│ • subject_id (FK)       │◄────┐
│ • score (nullable)      │     │
│ • registered_at         │     │(n-n)
└─────────────────────────┘     │
            │                    │
            │ subject_id         │
            └────────────────────┤
                         ┌──────────────────┐
                         │     Subject      │
                         ├──────────────────┤
                         │ • id (PK)        │
                         │ • subject_name   │
                         │ • created_at     │
                         └──────────────────┘
    </pre>
</div>

<h2>📝 Quan hệ Chi tiết</h2>

<div class="grid">
    <div class="grid-item">
        <div class="grid-item-title">1️⃣ Quan hệ 1-n: Classroom ↔ Student</div>
        <ul>
            <li><strong>1 Classroom</strong> có nhiều Students</li>
            <li><strong>Student.class_id</strong> là Foreign Key tham chiếu đến <strong>Classroom.id</strong></li>
            <li><strong>Cascade Delete:</strong> Xóa lớp → Xóa tất cả sinh viên của lớp đó</li>
            <li>Ví dụ: CNTT1 có 30 sinh viên</li>
        </ul>
    </div>

    <div class="grid-item">
        <div class="grid-item-title">2️⃣ Quan hệ n-n: Student ↔ Subject</div>
        <ul>
            <li><strong>1 Student</strong> đăng ký nhiều Subjects</li>
            <li><strong>1 Subject</strong> được nhiều Students đăng ký</li>
            <li>Sử dụng bảng <strong>pivot: student_subject</strong></li>
            <li>Chứa dữ liệu cụ thể: score, registered_at</li>
            <li>Ví dụ: Sinh viên A đăng ký 5 môn với 5 điểm khác nhau</li>
        </ul>
    </div>
</div>

<h2>🔑 Primary Key vs Foreign Key</h2>

<div class="alert alert-info">
    <strong>Primary Key (PK):</strong> Khóa chính - Định danh duy nhất cho mỗi bản ghi
    <ul>
        <li>Mỗi bảng có 1 Primary Key duy nhất</li>
        <li>Không được NULL</li>
        <li>VD: Classroom.id, Student.id</li>
    </ul>
</div>

<div class="alert alert-info">
    <strong>Foreign Key (FK):</strong> Khóa ngoài - Tham chiếu đến Primary Key của bảng khác
    <ul>
        <li>Dùng để thiết lập quan hệ giữa các bảng</li>
        <li>Có thể NULL (nếu không bắt buộc)</li>
        <li>VD: Student.class_id tham chiếu Classroom.id</li>
    </ul>
</div>

<h2>✅ Kết luận</h2>

<div class="card">
    <div class="card-title">Đã hoàn thành</div>
    <p class="card-description">
        ✅ Xác định 3 loại quan hệ<br>
        ✅ Ghi chú đầy đủ PK & FK<br>
        ✅ Thể hiện tất cả attributes<br>
        ✅ Thiết lập mối quan hệ logic
    </p>
</div>

<div class="btn-group">
    <a href="/bai2" class="btn btn-primary">→ Bài 2: Migrations</a>
</div>

@endsection
