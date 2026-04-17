@extends('layouts.app')

@section('title', 'Bài 2: Migrations & Models')

@section('content')
<div class="breadcrumb">
    <a href="/">Trang chủ</a>
    <span>/</span>
    <span>Bài 2: Migrations & Models</span>
</div>

<h1>🔧 Bài 2: Tạo Migrations & Models</h1>
<p class="subtitle">Thiết lập cơ sở dữ liệu cho hệ thống</p>

<div class="highlight-box">
    <h3>🎯 Yêu cầu</h3>
    <ul>
        <li>Viết migration cho Classroom, Student, Subject, student_subject</li>
        <li>Khai báo đúng FK và cascade khi xóa</li>
        <li>Tạo Models tương ứng</li>
    </ul>
</div>

<h2>📦 Migrations</h2>

<div class="card">
    <div class="card-title">📄 Migration: 2026_04_17_033311_create_classrooms_table.php</div>
    <pre><code class="language-php">Schema::create('classrooms', function (Blueprint $table) {
    $table->id();
    $table->string('class_name');
    $table->timestamps();
});</code></pre>
    <p><strong>Mô tả:</strong> Bảng lớp học đơn giản với tên lớp</p>
</div>

<div class="card">
    <div class="card-title">📄 Migration: 2026_04_17_033312_create_students_table.php</div>
    <pre><code class="language-php">Schema::create('students', function (Blueprint $table) {
    $table->id();
    $table->string('student_name');
    $table->foreignId('class_id')->constrained()->cascadeOnDelete();
    $table->boolean('active')->default(true); // cho bài 5
    $table->timestamps();
});</code></pre>
    <p><strong>Mô tả:</strong> Bảng sinh viên với Foreign Key tới Classroom</p>
</div>

<div class="card">
    <div class="card-title">📄 Migration: 2026_04_17_033312_create_subjects_table.php</div>
    <pre><code class="language-php">Schema::create('subjects', function (Blueprint $table) {
    $table->id();
    $table->string('subject_name');
    $table->timestamps();
});</code></pre>
    <p><strong>Mô tả:</strong> Bảng môn học đơn giản</p>
</div>

<div class="card">
    <div class="card-title">📄 Migration: 2026_04_17_033313_create_student_subject_table.php</div>
    <pre><code class="language-php">Schema::create('student_subject', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained()->cascadeOnDelete();
    $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
    $table->float('score')->nullable();
    $table->timestamp('registered_at');
    $table->timestamps();
    
    // Đảm bảo không đăng ký 1 môn 2 lần
    $table->unique(['student_id', 'subject_id']);
});</code></pre>
    <p><strong>Mô tả:</strong> Bảng pivot - Đăng ký môn học</p>
</div>

<h2>📚 Models</h2>

<div class="grid">
    <div class="grid-item">
        <div class="grid-item-title">👥 Model: Classroom</div>
        <pre><code class="language-php">namespace App\Models;

class Classroom extends Model
{
    protected $fillable = ['class_name'];

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}</code></pre>
    </div>

    <div class="grid-item">
        <div class="grid-item-title">👤 Model: Student</div>
        <pre><code class="language-php">namespace App\Models;

class Student extends Model
{
    protected $fillable = [
        'student_name', 'class_id', 'active'
    ];

    public function classroom()
    {
        return $this->belongsTo(
            Classroom::class, 'class_id'
        );
    }

    public function subjects()
    {
        return $this->belongsToMany(
            Subject::class, 'student_subject'
        )->withPivot(['score', 'registered_at']);
    }
}</code></pre>
    </div>

    <div class="grid-item">
        <div class="grid-item-title">📖 Model: Subject</div>
        <pre><code class="language-php">namespace App\Models;

class Subject extends Model
{
    protected $fillable = ['subject_name'];

    public function students()
    {
        return $this->belongsToMany(
            Student::class, 'student_subject'
        )->withPivot(['score', 'registered_at']);
    }
}</code></pre>
    </div>
</div>

<h2>🚀 Chạy Migrations</h2>

<div class="alert alert-success">
    <strong>Lệnh chạy:</strong>
    <pre>php artisan migrate</pre>
    Sẽ tạo 4 bảng: classrooms, students, subjects, student_subject
</div>

<div class="alert alert-warning">
    <strong>Để reset database:</strong>
    <pre>php artisan migrate:refresh</pre>
    Xóa tất cả bảng rồi tạo lại
</div>

<h2>✅ Kết quả</h2>

<div class="card">
    <div class="card-title">Các bảng đã tạo</div>
    <ul>
        <li>✅ classrooms</li>
        <li>✅ students (có FK tới classrooms)</li>
        <li>✅ subjects</li>
        <li>✅ student_subject (pivot)</li>
    </ul>
</div>

<div class="btn-group">
    <a href="/bai1" class="btn btn-secondary">← Bài 1: ERD</a>
    <a href="/bai3" class="btn btn-primary">→ Bài 3: Relationships</a>
</div>

@endsection
