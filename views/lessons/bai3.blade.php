@extends('layouts.app')

@section('title', 'Bài 3: Eloquent Relationships')

@section('content')
<div class="breadcrumb">
    <a href="/">Trang chủ</a>
    <span>/</span>
    <span>Bài 3: Eloquent Relationships</span>
</div>

<h1>🔗 Bài 3: Khai báo Quan hệ Eloquent</h1>
<p class="subtitle">Thiết lập relationships giữa các Models</p>

<div class="highlight-box">
    <h3>🎯 Yêu cầu</h3>
    <ul>
        <li>Khai báo: Classroom::hasMany() & Student::belongsTo()</li>
        <li>Khai báo: Student::belongsToMany() & Subject::belongsToMany()</li>
        <li>Sử dụng withPivot() & withTimestamps()</li>
    </ul>
</div>

<h2>🔗 Các loại Relationships</h2>

<div class="card">
    <div class="card-title">1️⃣ Quan hệ 1-n: hasMany() & belongsTo()</div>
    <p>Classroom (1 lớp) → (n sinh viên) Student</p>
    <div style="background: #f5f5f5; padding: 15px; border-radius: 6px; margin-top: 10px;">
        <strong>Classroom Model:</strong>
        <pre><code class="language-php">public function students()
{
    return $this->hasMany(Student::class);
    // Tương đương: hasMany(Student::class, 'class_id', 'id')
}</code></pre>
        <strong>Sử dụng:</strong>
        <pre><code class="language-php">$classroom = Classroom::find(1);
$students = $classroom->students; // Lấy tất cả sinh viên
$count = $classroom->students()->count();</code></pre>
    </div>
</div>

<div class="card">
    <div class="card-title">1️⃣ Quan hệ 1-n (ngược): belongsTo()</div>
    <p>Student (1 sinh viên) → (1 lớp) Classroom</p>
    <div style="background: #f5f5f5; padding: 15px; border-radius: 6px; margin-top: 10px;">
        <strong>Student Model:</strong>
        <pre><code class="language-php">public function classroom()
{
    return $this->belongsTo(Classroom::class, 'class_id');
    // Tương đương: belongsTo(Classroom::class, 'class_id', 'id')
}</code></pre>
        <strong>Sử dụng:</strong>
        <pre><code class="language-php">$student = Student::find(1);
$classroom = $student->classroom; // Lớp của sinh viên này
echo $student->classroom->class_name;</code></pre>
    </div>
</div>

<div class="card">
    <div class="card-title">2️⃣ Quan hệ n-n: belongsToMany()</div>
    <p>Student (n sinh viên) ↔ (n môn) Subject</p>
    <div style="background: #f5f5f5; padding: 15px; border-radius: 6px; margin-top: 10px;">
        <strong>Student Model:</strong>
        <pre><code class="language-php">public function subjects()
{
    return $this->belongsToMany(
        Subject::class, 
        'student_subject'  // Pivot table
    )
    ->withPivot(['score', 'registered_at'])
    ->withTimestamps();
}</code></pre>
        <strong>Subject Model:</strong>
        <pre><code class="language-php">public function students()
{
    return $this->belongsToMany(
        Student::class, 
        'student_subject'
    )
    ->withPivot(['score', 'registered_at'])
    ->withTimestamps();
}</code></pre>
    </div>
</div>

<h2>📝 Sử dụng Relationships</h2>

<div class="grid">
    <div class="grid-item">
        <div class="grid-item-title">Lấy dữ liệu</div>
        <pre><code class="language-php">// Lấy tất cả sinh viên của lớp
$classroom = Classroom::find(1);
$students = $classroom->students;

// Lấy lớp của sinh viên
$student = Student::find(1);
$classroom = $student->classroom;

// Lấy tất cả môn của sinh viên
$subjects = $student->subjects;

// Lấy điểm của môn
foreach ($student->subjects as $subject) {
    echo $subject->pivot->score;
}</code></pre>
    </div>

    <div class="grid-item">
        <div class="grid-item-title">Eager Loading</div>
        <pre><code class="language-php">// ❌ N+1 Query Problem
$students = Student::all();
foreach ($students as $student) {
    echo $student->classroom->class_name;
}</code></pre>
        <p style="color: #d32f2f; margin-top: 10px;"><strong>⚠️ Problem:</strong> Query 1 lần + n lần (từng sinh viên)</p>
        <pre><code class="language-php">// ✅ Eager Loading
$students = Student::with('classroom')->all();
foreach ($students as $student) {
    echo $student->classroom->class_name;
}</code></pre>
        <p style="color: #4caf50; margin-top: 10px;"><strong>✓ Solution:</strong> Query 2 lần</p>
    </div>
</div>

<h2>🔗 Pivot Table Operations</h2>

<div class="card">
    <div class="card-title">Đăng ký môn học</div>
    <pre><code class="language-php">$student = Student::find(1);
$subjectId = 5;

// Đăng ký
$student->subjects()->attach($subjectId, [
    'score' => null,
    'registered_at' => now()
]);

// Hoặc với pivot data
$student->subjects()->attach($subjectId, [
    'score' => 8.5,
    'registered_at' => now()
]);</code></pre>
</div>

<div class="card">
    <div class="card-title">Cập nhật điểm</div>
    <pre><code class="language-php">$student = Student::find(1);

// Cập nhật điểm môn học
$student->subjects()->updateExistingPivot($subjectId, [
    'score' => 9.0
]);</code></pre>
</div>

<div class="card">
    <div class="card-title">Hủy đăng ký</div>
    <pre><code class="language-php">$student = Student::find(1);

// Hủy đăng ký 1 môn
$student->subjects()->detach($subjectId);

// Hủy đăng ký tất cả môn
$student->subjects()->detach();</code></pre>
</div>

<h2>✅ Mô tả relationships</h2>

<table>
    <thead>
        <tr>
            <th>Quan hệ</th>
            <th>Method</th>
            <th>Bên 1</th>
            <th>Bên n</th>
            <th>Ví dụ</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>1-n</strong></td>
            <td>hasMany()</td>
            <td>Classroom</td>
            <td>Student</td>
            <td>1 lớp có nhiều sinh viên</td>
        </tr>
        <tr>
            <td><strong>1-n</strong></td>
            <td>belongsTo()</td>
            <td>Student</td>
            <td>Classroom</td>
            <td>1 sinh viên thuộc 1 lớp</td>
        </tr>
        <tr>
            <td><strong>n-n</strong></td>
            <td>belongsToMany()</td>
            <td colspan="2">Student & Subject</td>
            <td>1 sinh viên đăng ký nhiều môn, 1 môn có nhiều sinh viên</td>
        </tr>
    </tbody>
</table>

<h2>✅ Kết quả bài tập</h2>

<div class="card">
    <div class="card-title">Đã hoàn thành</div>
    <ul>
        <li>✅ Classroom::hasMany(Student)</li>
        <li>✅ Student::belongsTo(Classroom)</li>
        <li>✅ Student::belongsToMany(Subject) với withPivot()</li>
        <li>✅ Subject::belongsToMany(Student)</li>
        <li>✅ Các phương thức: attach, detach, updateExistingPivot</li>
    </ul>
</div>

<div class="btn-group">
    <a href="/bai2" class="btn btn-secondary">← Bài 2: Migrations</a>
    <a href="/bai4" class="btn btn-primary">→ Bài 4: Queries</a>
</div>

@endsection
