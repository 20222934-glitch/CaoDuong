@extends('layouts.app')

@section('title', 'Trang chủ - Bài tập Quản lý Sinh viên')

@section('content')
<h1>🎓 Bài tập Chương 4: Quản lý Sinh viên</h1>
<p class="subtitle">Hệ thống Quản lý Sinh viên - Laravel (Bài 1 → Bài 7)</p>

<div class="highlight-box">
    <h3>👋 Chào mừng!</h3>
    <p>Hệ thống này bao gồm 7 bài tập, từ cơ bản đến nâng cao, giúp bạn hiểu sâu về Laravel.</p>
</div>

<h2>📋 Danh sách Bài tập</h2>

<div class="grid">
    <div class="grid-item">
        <div class="grid-item-title">Bài 1: Vẽ ERD</div>
        <p>Entity Relationship Diagram - Mô hình dữ liệu</p>
        <ul>
            <li>Quan hệ 1-n: Classroom ↔ Student</li>
            <li>Quan hệ n-n: Student ↔ Subject</li>
            <li>Các attributes: PK, FK, score, registered_at</li>
        </ul>
        <a href="/bai1" class="btn btn-primary">Xem chi tiết →</a>
    </div>

    <div class="grid-item">
        <div class="grid-item-title">Bài 2: Migrations & Models</div>
        <p>Tạo bảng dữ liệu trong database</p>
        <ul>
            <li>Migration Classroom, Student, Subject</li>
            <li>Bảng pivot: student_subject</li>
            <li>Foreign Keys & Cascade Delete</li>
        </ul>
        <a href="/bai2" class="btn btn-primary">Xem chi tiết →</a>
    </div>

    <div class="grid-item">
        <div class="grid-item-title">Bài 3: Eloquent Relationships</div>
        <p>Khai báo quan hệ giữa các Models</p>
        <ul>
            <li>hasMany() & belongsTo()</li>
            <li>belongsToMany() với pivot</li>
            <li>withPivot() & withTimestamps()</li>
        </ul>
        <a href="/bai3" class="btn btn-primary">Xem chi tiết →</a>
    </div>

    <div class="grid-item">
        <div class="grid-item-title">Bài 4: Query Builder & Eloquent</div>
        <p>4 truy vấn nâng cao</p>
        <ul>
            <li>Lấy sinh viên theo lớp</li>
            <li>Môn học của sinh viên</li>
            <li>Thống kê sinh viên</li>
            <li>LEFT JOIN + groupBy</li>
        </ul>
        <a href="/bai4" class="btn btn-primary">Xem chi tiết →</a>
    </div>

    <div class="grid-item">
        <div class="grid-item-title">Bài 5: Local & Global Scopes</div>
        <p>Scopes - Điều kiện cụ bộ & toàn cục</p>
        <ul>
            <li>scopeActive() - Local Scope</li>
            <li>Global Scope - Sắp xếp theo tên</li>
            <li>Sử dụng Scopes trong Query</li>
        </ul>
        <a href="/bai5" class="btn btn-primary">Xem chi tiết →</a>
    </div>

    <div class="grid-item">
        <div class="grid-item-title">Bài 6: Repository Pattern</div>
        <p>Design Pattern - Quản lý dữ liệu</p>
        <ul>
            <li>StudentRepositoryInterface</li>
            <li>StudentRepository - Implementation</li>
            <li>Dependency Injection & Binding</li>
        </ul>
        <a href="/bai6" class="btn btn-primary">Xem chi tiết →</a>
    </div>

    <div class="grid-item">
        <div class="grid-item-title">Bài 7: REST API Full Module</div>
        <p>API hoàn chỉnh để quản lý dữ liệu</p>
        <ul>
            <li>CRUD endpoints cho tất cả resources</li>
            <li>JSON response chuẩn REST</li>
            <li>Error handling & Validation</li>
        </ul>
        <a href="/bai7" class="btn btn-primary">Xem chi tiết →</a>
    </div>
</div>

<h2>🗄️ Database</h2>
<div class="alert alert-info">
    <strong>⚠️ Lưu ý:</strong> Để chạy bài tập này, bạn cần có MySQL chạy trên XAMPP (hoặc server khác).
    <br><br>
    <strong>Cách cấu hình:</strong>
    <ol>
        <li>Mở XAMPP Control Panel, khởi động Apache & MySQL</li>
        <li>Chỉnh sửa file <code>.env</code>:
            <pre>DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cao_duy_duong_bkt
DB_USERNAME=root
DB_PASSWORD=</pre>
        </li>
        <li>Chạy: <code>php artisan migrate</code></li>
        <li>Chạy seeder (tạo dữ liệu test): <code>php artisan db:seed</code></li>
    </ol>
</div>

<h2>📞 API Base URL</h2>
<div class="alert alert-success">
    <strong>Địa chỉ API:</strong> <code>http://127.0.0.1:8000/api</code>
    <br><br>
    <strong>Ví dụ:</strong>
    <ul>
        <li>GET: <code>http://127.0.0.1:8000/api/students</code> - Lấy tất cả sinh viên</li>
        <li>GET: <code>http://127.0.0.1:8000/api/classrooms</code> - Lấy tất cả lớp</li>
        <li>GET: <code>http://127.0.0.1:8000/api/subjects</code> - Lấy tất cả môn</li>
    </ul>
</div>

<h2>🚀 Để bắt đầu</h2>
<ol class="list-item" style="margin-left:0">
    <li class="list-item">Cài đặt dependencies: <code>composer install</code></li>
    <li class="list-item">Tạo file .env: <code>cp .env.example .env</code></li>
    <li class="list-item">Tạo APP_KEY: <code>php artisan key:generate</code></li>
    <li class="list-item">Chạy migrations: <code>php artisan migrate</code></li>
    <li class="list-item">Khởi động server: <code>php artisan serve</code></li>
    <li class="list-item">Truy cập: <code>http://127.0.0.1:8000</code></li>
</ol>

@endsection
