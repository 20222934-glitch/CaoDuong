@extends('layouts.app')

@section('title', 'Bài 5: Local & Global Scopes')

@section('content')
<div class="breadcrumb">
    <a href="/">Trang chủ</a>
    <span>/</span>
    <span>Bài 5: Scopes</span>
</div>

<h1>🔍 Bài 5: Local Scope & Global Scope</h1>
<p class="subtitle">Đơn giản hóa các điều kiện truy vấn</p>

<div class="highlight-box">
    <h3>🎯 Yêu cầu</h3>
    <ul>
        <li>Tạo Local Scope: scopeActive($query) - Lấy sinh viên active</li>
        <li>Tạo Global Scope: Tự động sắp xếp theo tên tăng dần</li>
        <li>Áp dụng vào StudentController</li>
    </ul>
</div>

<h2>📌 Local Scope</h2>

<div class="card">
    <div class="card-title">❓ Local Scope là gì?</div>
    <p>Local Scope là một method trong Model bắt đầu từ "scope" mà có thể được gọi trực tiếp với chuỗi method chaining.</p>
</div>

<div class="card">
    <div class="card-title">✅ Tạo Local Scope: scopeActive()</div>
    <pre><code class="language-php">// app/Models/Student.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    // Local Scope
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}</code></pre>
</div>

<div class="card">
    <div class="card-title">📝 Sử dụng Local Scope</div>
    <pre><code class="language-php">// Controller
$activeStudents = Student::active()->get();

// Có thể kết hợp với điều kiện khác
$activeStudentsInClass1 = Student::active()
    ->where('class_id', 1)
    ->get();

// Hoặc với paginate
$activeStudents = Student::active()
    ->paginate(15);

// Kiểm tra số lượng
$count = Student::active()->count();</code></pre>
</div>

<h2>🌍 Global Scope</h2>

<div class="card">
    <div class="card-title">❓ Global Scope là gì?</div>
    <p>Global Scope là điều kiện tự động áp dụng cho TẤT CẢ các query của Model, mà không cần phải gọi.</p>
</div>

<div class="card">
    <div class="card-title">✅ Tạo Global Scope: Sắp xếp theo tên</div>
    <pre><code class="language-php">// app/Models/Student.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Student extends Model
{
    // Global Scope
    protected static function booted()
    {
        static::addGlobalScope('orderByName', function (Builder $builder) {
            $builder->orderBy('student_name', 'asc');
        });
    }
}</code></pre>
</div>

<div class="card">
    <div class="card-title">📝 Sử dụng Global Scope</div>
    <pre><code class="language-php">// Tất cả query tự động sắp xếp theo tên ASC
$students = Student::all(); 
// ↑ Đã được sắp xếp: Anh, Bình, Chi, Dũng, ...

$students = Student::where('class_id', 1)->get();
// ↑ Cũng sắp xếp theo tên

$students = Student::active()->get();
// ↑ Lấy active AND sắp xếp theo tên</code></pre>
</div>

<h2>🚫 Bỏ qua Global Scope</h2>

<div class="card">
    <div class="card-title">Nếu muốn bỏ qua Global Scope</div>
    <pre><code class="language-php">// Bỏ qua 1 Global Scope
$students = Student::withoutGlobalScope('orderByName')->get();

// Bỏ qua tất cả Global Scopes
$students = Student::withoutGlobalScopes()->get();

// Bỏ qua theo class
$students = Student::withoutGlobalScope(OrderByName::class)->get();</code></pre>
</div>

<h2>📊 So sánh Local vs Global Scope</h2>

<table>
    <thead>
        <tr>
            <th>Tính năng</th>
            <th>Local Scope</th>
            <th>Global Scope</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Tự động áp dụng</strong></td>
            <td>❌ Không</td>
            <td>✅ Có</td>
        </tr>
        <tr>
            <td><strong>Cách gọi</strong></td>
            <td><code>Student::active()</code></td>
            <td>Tự động</td>
        </tr>
        <tr>
            <td><strong>Có thể bỏ qua</strong></td>
            <td>❌ Không dễ</td>
            <td>✅ Có (withoutGlobalScope)</td>
        </tr>
        <tr>
            <td><strong>Sử dụng</strong></td>
            <td>Điều kiện tùy chọn</td>
            <td>Điều kiện bắt buộc</td>
        </tr>
        <tr>
            <td><strong>Ví dụ</strong></td>
            <td>active(), published(), featured()</td>
            <td>Sắp xếp, Soft Delete, Multi-tenant</td>
        </tr>
    </tbody>
</table>

<h2>💡 Các ví dụ Local Scope</h2>

<div class="grid">
    <div class="grid-item">
        <div class="grid-item-title">scopeActive()</div>
        <pre><code class="language-php">public function scopeActive($query)
{
    return $query->where('active', true);
}

// Sử dụng
Student::active()->get();</code></pre>
    </div>

    <div class="grid-item">
        <div class="grid-item-title">scopeByClass()</div>
        <pre><code class="language-php">public function scopeByClass($query, $classId)
{
    return $query->where('class_id', $classId);
}

// Sử dụng
Student::byClass(1)->get();
Student::byClass(1)->active()->get();</code></pre>
    </div>

    <div class="grid-item">
        <div class="grid-item-title">scopeByName()</div>
        <pre><code class="language-php">public function scopeByName($query, $name)
{
    return $query->where('student_name', 'like', "%$name%");
}

// Sử dụng
Student::byName('Nguyễn')->get();
Student::active()->byName('Nguyễn')->get();</code></pre>
    </div>

    <div class="grid-item">
        <div class="grid-item-title">scopeRecent()</div>
        <pre><code class="language-php">public function scopeRecent($query)
{
    return $query->orderBy('created_at', 'desc');
}

// Sử dụng
Student::recent()->paginate();</code></pre>
    </div>
</div>

<h2>✅ Kết quả</h2>

<div class="card">
    <div class="card-title">Đã hoàn thành</div>
    <ul>
        <li>✅ Local Scope: scopeActive($query)</li>
        <li>✅ Global Scope: Sắp xếp theo tên tăng dần</li>
        <li>✅ Có thể kết hợp nhiều scopes</li>
        <li>✅ Có thể bỏ qua global scope khi cần</li>
    </ul>
</div>

<div class="btn-group">
    <a href="/bai4" class="btn btn-secondary">← Bài 4: Queries</a>
    <a href="/bai6" class="btn btn-primary">→ Bài 6: Repository Pattern</a>
</div>

@endsection
