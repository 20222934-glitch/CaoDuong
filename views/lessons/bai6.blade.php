@extends('layouts.app')

@section('title', 'Bài 6: Repository Pattern')

@section('content')
<div class="breadcrumb">
    <a href="/">Trang chủ</a>
    <span>/</span>
    <span>Bài 6: Repository Pattern</span>
</div>

<h1>🏗️ Bài 6: Repository Pattern</h1>
<p class="subtitle">Design Pattern - Tách biệt Logic từ Controller</p>

<div class="highlight-box">
    <h3>🎯 Yêu cầu</h3>
    <ul>
        <li>Tạo interface: StudentRepositoryInterface</li>
        <li>Tạo implement: StudentRepository</li>
        <li>Bind vào AppServiceProvider</li>
        <li>Sử dụng trong Controller qua Dependency Injection</li>
    </ul>
</div>

<h2>❓ Repository Pattern là gì?</h2>

<div class="card">
    <div class="card-title">Khái niệm</div>
    <p>Repository Pattern là một thiết kế mẫu giúp tách biệt logic truy cập dữ liệu khỏi Business Logic. 
    Nó hoạt động như một "Repository" (kho chứa) dữ liệu.</p>
</div>

<div class="card">
    <div class="card-title">Lợi ích</div>
    <ul>
        <li><strong>Tách biệt:</strong> Controller không cần biết cách truy cập DB</li>
        <li><strong>Dễ test:</strong> Có thể mock Repository khi viết unit test</li>
        <li><strong>Dễ bảo trì:</strong> Thay đổi DB logic ở một chỗ</li>
        <li><strong>Tái sử dụng:</strong> Nhiều Controller có thể dùng 1 Repository</li>
        <li><strong>Flexibility:</strong> Dễ dàng thay đổi data source (DB → API → ...)</li>
    </ul>
</div>

<h2>🏗️ Cấu trúc Repository Pattern</h2>

<div style="background: #f5f5f5; padding: 20px; border-radius: 8px; margin: 20px 0;">
    <pre><code class="language-bash">
┌──────────────────────────────────────┐
│          Controller                  │
│  (StudentController)                 │
└──────────────┬───────────────────────┘
               │ (Dependency Injection)
               ↓
┌──────────────────────────────────────┐
│      Repository Interface            │
│  (StudentRepositoryInterface)        │
│  - Method Contracts                  │
└──────────────┬───────────────────────┘
               │ (implements)
               ↓
┌──────────────────────────────────────┐
│     Repository Implementation        │
│    (StudentRepository)               │
│    - Queries đến Database            │
│    - Business Logic                  │
└──────────────┬───────────────────────┘
               │
               ↓
┌──────────────────────────────────────┐
│         Database Layer               │
│    (Eloquent/Query Builder)          │
└──────────────────────────────────────┘
    </code></pre>
</div>

<h2>1️⃣ StudentRepositoryInterface</h2>

<div class="card">
    <div class="card-title">Interface - Định nghĩa các methods</div>
    <pre><code class="language-php">// app/Repositories/StudentRepositoryInterface.php
namespace App\Repositories;

interface StudentRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function studentsByClass($classId);
    public function getRegisteredSubjects($studentId);
    public function registerSubject($studentId, $subjectId);
    public function countByClass();
    // ... các methods khác
}</code></pre>
</div>

<h2>2️⃣ StudentRepository Implementation</h2>

<div class="card">
    <div class="card-title">Implementation - Chi tiết các methods</div>
    <pre><code class="language-php">// app/Repositories/StudentRepository.php
namespace App\Repositories;

use App\Models\Student;

class StudentRepository implements StudentRepositoryInterface
{
    public function all()
    {
        return Student::with('classroom', 'subjects')->get();
    }

    public function find($id)
    {
        return Student::with('classroom', 'subjects')->findOrFail($id);
    }

    public function create(array $data)
    {
        return Student::create($data);
    }

    public function studentsByClass($classId)
    {
        return Student::where('class_id', $classId)
            ->with('classroom')
            ->get();
    }

    // ... các methods khác
}</code></pre>
</div>

<h2>3️⃣ Binding vào Service Container</h2>

<div class="card">
    <div class="card-title">AppServiceProvider - Boot the Service</div>
    <pre><code class="language-php">// app/Providers/AppServiceProvider.php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\StudentRepositoryInterface;
use App\Repositories\StudentRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Binding - Khi Request StudentRepositoryInterface,
        // Laravel sẽ tự động inject StudentRepository
        $this->app->bind(
            StudentRepositoryInterface::class,
            StudentRepository::class
        );
    }
}</code></pre>
</div>

<h2>4️⃣ Sử dụng trong Controller</h2>

<div class="card">
    <div class="card-title">StudentController - Sử dụng Repository</div>
    <pre><code class="language-php">// app/Http/Controllers/Api/StudentController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\StudentRepositoryInterface;

class StudentController extends Controller
{
    protected $studentRepository;

    // Dependency Injection
    public function __construct(StudentRepositoryInterface $studentRepository)
    {
        $this->studentRepository = $studentRepository;
    }

    // Sử dụng
    public function index()
    {
        $students = $this->studentRepository->all();
        return response()->json($students);
    }

    public function show($id)
    {
        $student = $this->studentRepository->find($id);
        return response()->json($student);
    }

    public function store(Request $request)
    {
        $student = $this->studentRepository->create($request->validated());
        return response()->json($student, 201);
    }
}</code></pre>
</div>

<h2>✅ Flow khi chạy</h2>

<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 8px; margin: 20px 0;">
    <pre><code class="language-
">
1️⃣ HTTP Request đến StudentController
   ↓
2️⃣ Constructor cần StudentRepositoryInterface
   ↓
3️⃣ Service Container tìm binding
   ↓
4️⃣ Laravel tạo instance StudentRepository
   ↓
5️⃣ Inject vào Constructor
   ↓
6️⃣ Method có thể dùng $this->studentRepository
   ↓
7️⃣ Response trả về
    </code></pre>
</div>

<h2>🔄 Flow Dependency Injection</h2>

<table>
    <thead>
        <tr>
            <th>Bước</th>
            <th>Xảy ra</th>
            <th>Kết quả</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>1</strong></td>
            <td>HTTP Request → StudentController::store()</td>
            <td>Constructor được gọi</td>
        </tr>
        <tr>
            <td><strong>2</strong></td>
            <td>Constructor yêu cầu StudentRepositoryInterface</td>
            <td>Laravel Service Container khởi động</td>
        </tr>
        <tr>
            <td><strong>3</strong></td>
            <td>Kiểm tra binding trong Provider</td>
            <td>Tìm thấy: StudentRepositoryInterface → StudentRepository</td>
        </tr>
        <tr>
            <td><strong>4</strong></td>
            <td>Tạo instance StudentRepository</td>
            <td>Instantiate new StudentRepository()</td>
        </tr>
        <tr>
            <td><strong>5</strong></td>
            <td>Inject vào Constructor</td>
            <td>$this->studentRepository = new StudentRepository()</td>
        </tr>
        <tr>
            <td><strong>6</strong></td>
            <td>Method có thể sử dụng</td>
            <td>$this->studentRepository→all()</td>
        </tr>
    </tbody>
</table>

<h2>💡 Lợi ích Dependency Injection</h2>

<div class="grid">
    <div class="grid-item">
        <div class="grid-item-title">Trước DI</div>
        <pre><code class="language-php">class StudentController {
    public function index()
    {
        $repo = new StudentRepository();
        // ❌ Tightly coupled
        // ❌ Khó test
    }
}</code></pre>
    </div>

    <div class="grid-item">
        <div class="grid-item-title">Sau DI</div>
        <pre><code class="language-php">class StudentController {
    public function __construct(
        StudentRepositoryInterface $repo
    ) {
        $this->repo = $repo;
        // ✅ Loosely coupled
        // ✅ Dễ test
        // ✅ Dễ bảo trì
    }
}</code></pre>
    </div>
</div>

<h2>✅ Kết quả</h2>

<div class="card">
    <div class="card-title">Đã hoàn thành</div>
    <ul>
        <li>✅ StudentRepositoryInterface với tất cả method contracts</li>
        <li>✅ StudentRepository implements tất cả methods</li>
        <li>✅ Binding trong AppServiceProvider</li>
        <li>✅ StudentController sử dụng qua DI</li>
        <li>✅ Code tách biệt, dễ test, dễ bảo trì</li>
    </ul>
</div>

<div class="btn-group">
    <a href="/bai5" class="btn btn-secondary">← Bài 5: Scopes</a>
    <a href="/bai7" class="btn btn-primary">→ Bài 7: REST API</a>
</div>

@endsection
