@extends('layouts.app')

@section('title', 'Bài 4: Query Builder & Advanced Eloquent')

@section('content')
<div class="breadcrumb">
    <a href="/">Trang chủ</a>
    <span>/</span>
    <span>Bài 4: Queries</span>
</div>

<h1>🔍 Bài 4: Query Builder & Advanced Eloquent</h1>
<p class="subtitle">4 truy vấn nâng cao cho hệ thống Quản lý Sinh viên</p>

<div class="highlight-box">
    <h3>🎯 Yêu cầu</h3>
    <ul>
        <li>Lấy danh sách sinh viên thuộc lớp "CNTT1"</li>
        <li>Lấy tất cả môn học mà sinh viên ID=5 đã đăng ký</li>
        <li>Đếm số sinh viên theo từng lớp</li>
        <li>Lấy sinh viên kèm số lượng môn đăng ký (LEFT JOIN + groupBy)</li>
    </ul>
</div>

<h2>📊 Query 1: Sinh viên theo lớp "CNTT1"</h2>

<div class="card">
    <div class="card-title">❌ Cách 1: Query Builder (JOIN)</div>
    <pre><code class="language-php">$students = DB::table('students')
    ->join('classrooms', 'students.class_id', '=', 'classrooms.id')
    ->where('classrooms.class_name', 'CNTT1')
    ->select('students.*', 'classrooms.class_name')
    ->get();</code></pre>
</div>

<div class="card">
    <div class="card-title">✅ Cách 2: Eloquent (Recommended)</div>
    <pre><code class="language-php">// Cách A: whereHas
$students = Student::whereHas('classroom', function ($query) {
    $query->where('class_name', 'CNTT1');
})->get();

// Cách B: with + filter
$students = Student::with('classroom')
    ->whereHas('classroom', function ($query) {
        $query->where('class_name', 'CNTT1');
    })->get();</code></pre>
</div>

<h2>📚 Query 2: Môn học của sinh viên ID=5</h2>

<div class="card">
    <div class="card-title">❌ Cách 1: Query Builder</div>
    <pre><code class="language-php">$subjects = DB::table('subjects')
    ->join('student_subject', 'subjects.id', '=', 'student_subject.subject_id')
    ->where('student_subject.student_id', 5)
    ->select('subjects.*', 'student_subject.score', 'student_subject.registered_at')
    ->get();</code></pre>
</div>

<div class="card">
    <div class="card-title">✅ Cách 2: Eloquent (Recommended)</div>
    <pre><code class="language-php">$student = Student::find(5);
$subjects = $student->subjects()->get();

// Hoặc:
$subjects = Student::find(5)->subjects;</code></pre>
</div>

<h2>👥 Query 3: Đếm sinh viên theo lớp</h2>

<div class="card">
    <div class="card-title">❌ Cách 1: Query Builder (GROUP BY)</div>
    <pre><code class="language-php">$counts = DB::table('classrooms')
    ->leftJoin('students', 'classrooms.id', '=', 'students.class_id')
    ->select('classrooms.id', 'classrooms.class_name',
        DB::raw('COUNT(students.id) as total_students'))
    ->groupBy('classrooms.id', 'classrooms.class_name')
    ->get();</code></pre>
</div>

<div class="card">
    <div class="card-title">✅ Cách 2: Eloquent withCount (Recommended)</div>
    <pre><code class="language-php">$classrooms = Classroom::withCount('students')->get();

// Sử dụng:
foreach ($classrooms as $classroom) {
    echo "{$classroom->class_name}: {$classroom->students_count}";
}</code></pre>
</div>

<h2>👤 Query 4: Sinh viên + Số lượng môn (LEFT JOIN + groupBy)</h2>

<div class="card">
    <div class="card-title">❌ Cách 1: Query Builder</div>
    <pre><code class="language-php">$students = DB::table('students')
    ->leftJoin('student_subject', 'students.id', '=', 'student_subject.student_id')
    ->select(
        'students.id',
        'students.student_name',
        DB::raw('COUNT(student_subject.subject_id) as subjects_count')
    )
    ->groupBy('students.id', 'students.student_name')
    ->orderBy('subjects_count', 'DESC')
    ->get();</code></pre>
</div>

<div class="card">
    <div class="card-title">✅ Cách 2: Eloquent withCount (Recommended)</div>
    <pre><code class="language-php">$students = Student::withCount('subjects')->get();

// Với relationship eager loading
$students = Student::with('subjects')
    ->withCount('subjects')
    ->orderByDesc('subjects_count')
    ->get();</code></pre>
</div>

<h2>📈 So sánh Query Performance</h2>

<table>
    <thead>
        <tr>
            <th>Query</th>
            <th>Raw SQL</th>
            <th>Performance</th>
            <th>Tính sạch sẽ</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Query Builder</td>
            <td>Có</td>
            <td>⭐⭐⭐⭐⭐</td>
            <td>⭐⭐⭐</td>
        </tr>
        <tr>
            <td>Eloquent with()</td>
            <td>Không</td>
            <td>⭐⭐⭐⭐</td>
            <td>⭐⭐⭐⭐⭐</td>
        </tr>
        <tr>
            <td>Eloquent whereHas()</td>
            <td>Không</td>
            <td>⭐⭐⭐</td>
            <td>⭐⭐⭐⭐⭐</td>
        </tr>
        <tr>
            <td>Eloquent withCount()</td>
            <td>Không</td>
            <td>⭐⭐⭐⭐</td>
            <td>⭐⭐⭐⭐⭐</td>
        </tr>
    </tbody>
</table>

<h2>✅ Best Practices</h2>

<div class="alert alert-success">
    <strong>✓ Nên làm:</strong>
    <ul>
        <li>Dùng Eloquent relationships khi có thể</li>
        <li>Sử dụng with() để tránh N+1 Problem</li>
        <li>Dùng withCount() thay vì COUNT + GROUP BY</li>
        <li>Chunk dữ liệu lớn: <code>Student::chunk(100)</code></li>
    </ul>
</div>

<div class="alert alert-warning">
    <strong>✗ Không nên:</strong>
    <ul>
        <li>Lặp qua dữ liệu rồi query từng item</li>
        <li>Dùng Query Builder khi có Eloquent ready-made</li>
        <li>Query mà không eager load relationships</li>
        <li>Select * khi chỉ cần 1-2 cột</li>
    </ul>
</div>

<h2>✅ Kết quả</h2>

<div class="card">
    <div class="card-title">Đã hoàn thành 4 truy vấn</div>
    <ul>
        <li>✅ Query 1: Sinh viên theo lớp</li>
        <li>✅ Query 2: Môn của sinh viên</li>
        <li>✅ Query 3: Thống kê theo lớp</li>
        <li>✅ Query 4: Sinh viên + số môn</li>
    </ul>
</div>

<div class="btn-group">
    <a href="/bai3" class="btn btn-secondary">← Bài 3: Relationships</a>
    <a href="/bai5" class="btn btn-primary">→ Bài 5: Scopes</a>
</div>

@endsection
