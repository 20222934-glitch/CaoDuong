# ✅ HOÀN THÀNH BÀI TẬP CHƯƠNG 4 - QUẢN LÝ SINH VIÊN

## 📊 Tóm tắt công việc

Toàn bộ hệ thống Quản lý Sinh viên đã được triển khai đầy đủ với 7 bài tập chính.

---

## ✅ BÀI 1: VẼ ERD MÔ HÌNH

**Mô tả:** Vẽ Entity Relationship Diagram với 3 loại quan hệ

**Yêu cầu:**
- ✅ Quan hệ 1-n: Classroom ↔ Student
- ✅ Quan hệ n-n: Student ↔ Subject (qua bảng pivot student_subject)
- ✅ PK, FK, attributes đầy đủ

**Thực hiện:** 
- Models sử dụng relationships tương ứng
- Migration thể hiện cấu trúc đầu đầy đủ

---

## ✅ BÀI 2: TẠO MIGRATION & MODEL

**Yêu cầu:** Viết migration cho Classroom, Student, Subject, student_subject

**Hoàn thành:**

### 📄 Classroom Migration
```php
// database/migrations/2026_04_17_033311_create_classrooms_table.php
Schema::create('classrooms', function (Blueprint $table) {
    $table->id();
    $table->string('class_name');
    $table->timestamps();
});
```

### 📄 Student Migration  
```php
// database/migrations/2026_04_17_033312_create_students_table.php
$table->foreignId('class_id')->constrained()->cascadeOnDelete();
$table->boolean('active')->default(true); // cho bài 5
```

### 📄 Subject Migration
```php
// database/migrations/2026_04_17_033312_create_subjects_table.php
Schema::create('subjects', function (Blueprint $table) {
    $table->id();
    $table->string('subject_name');
    $table->timestamps();
});
```

### 📄 Pivot Table Migration
```php
// database/migrations/2026_04_17_033313_create_student_subject_table.php
$table->foreignId('student_id')->constrained()->cascadeOnDelete();
$table->foreignId('subject_id')->constrained()->cascadeOnDelete();
$table->float('score')->nullable();
$table->timestamp('registered_at');
$table->unique(['student_id', 'subject_id']);
```

**Các file:**
- ✅ `app/Models/Classroom.php`
- ✅ `app/Models/Student.php`
- ✅ `app/Models/Subject.php`

---

## ✅ BÀI 3: KHAI BÁO QUAN HỆ ELOQUENT

**Hoàn thành:**

### Classroom Model
```php
public function students() {
    return $this->hasMany(Student::class);
}
```

### Student Model
```php
public function classroom() {
    return $this->belongsTo(Classroom::class, 'class_id');
}

public function subjects() {
    return $this->belongsToMany(Subject::class, 'student_subject')
        ->withPivot(['score', 'registered_at'])
        ->withTimestamps();
}
```

### Subject Model
```php
public function students() {
    return $this->belongsToMany(Student::class, 'student_subject')
        ->withPivot(['score', 'registered_at'])
        ->withTimestamps();
}
```

---

## ✅ BÀI 4: QUERY BUILDER & ELOQUENT NÂng cao

**4 truy vấn chính:**

### 1️⃣ Lấy sinh viên lớp "CNTT1"
```php
// Eloquent
$students = Student::whereHas('classroom', function ($query) {
    $query->where('class_name', 'CNTT1');
})->get();

// Query Builder
$students = DB::table('students')
    ->join('classrooms', 'students.class_id', '=', 'classrooms.id')
    ->where('classrooms.class_name', 'CNTT1')
    ->select('students.*')
    ->get();
```

### 2️⃣ Lấy môn học của sinh viên ID = 5
```php
// Eloquent
$student = Student::find(5);
$subjects = $student->subjects()->get();

// Query Builder
$subjects = DB::table('subjects')
    ->join('student_subject', ...)
    ->where('student_subject.student_id', 5)
    ->select('subjects.*')
    ->get();
```

### 3️⃣ Đếm sinh viên theo lớp
```php
// Eloquent
$classrooms = Classroom::withCount('students')->get();

// Query Builder
$counts = DB::table('classrooms')
    ->leftJoin('students', ...)
    ->select(DB::raw('COUNT(students.id) as total_students'))
    ->groupBy('classrooms.id', 'classrooms.class_name')
    ->get();
```

### 4️⃣ Sinh viên + số lượng môn (LEFT JOIN + groupBy)
```php
// Query Builder
$students = DB::table('students')
    ->leftJoin('student_subject', 'students.id', '=', 'student_subject.student_id')
    ->select('students.id', 'students.student_name',
        DB::raw('COUNT(student_subject.subject_id) as subjects_count'))
    ->groupBy('students.id', 'students.student_name')
    ->get();
```

**File:** `app/Http/Controllers/QueryController.php`

---

## ✅ BÀI 5: LOCAL SCOPE & GLOBAL SCOPE

### Local Scope: scopeActive()
```php
// Student Model
public function scopeActive($query) {
    return $query->where('active', true);
}

// Sử dụng
$activeStudents = Student::active()->get();
```

### Global Scope: Sắp xếp theo tên
```php
// Student Model
protected static function booted() {
    static::addGlobalScope('orderByName', function (Builder $builder) {
        $builder->orderBy('student_name', 'asc');
    });
}
```

**File:** `app/Models/Student.php`

---

## ✅ BÀI 6: REPOSITORY PATTERN

### 📋 Interface
**File:** `app/Repositories/StudentRepositoryInterface.php`

```php
interface StudentRepositoryInterface {
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function studentsByClass($classId);
    public function getStudentsWithSubjectCount();
    public function countByClass();
    public function registerSubject($studentId, $subjectId, $score = null);
    public function getRegisteredSubjects($studentId);
    public function unregisterSubject($studentId, $subjectId);
    public function updateSubjectScore($studentId, $subjectId, $score);
}
```

### 🔧 Implementation
**File:** `app/Repositories/StudentRepository.php`

- ✅ Method `all()` - Lấy tất cả sinh viên
- ✅ Method `find($id)` - Tìm sinh viên theo ID
- ✅ Method `studentsByClass($classId)` - Lấy sinh viên theo lớp
- ✅ Method `registerSubject()` - Đăng ký môn học
- ✅ Tất cả các method khác

### 🔗 Binding trong AppServiceProvider
**File:** `app/Providers/AppServiceProvider.php`

```php
public function register(): void {
    $this->app->bind(
        StudentRepositoryInterface::class, 
        StudentRepository::class
    );
}
```

### 💉 Sử dụng trong Controller
```php
public function __construct(StudentRepositoryInterface $studentRepository) {
    $this->studentRepository = $studentRepository;
}
```

---

## ✅ BÀI 7: REST API (FULL MODULE STUDENT MANAGEMENT)

### 📡 Controllers
1. **StudentController** - `app/Http/Controllers/Api/StudentController.php`
2. **ClassroomController** - `app/Http/Controllers/Api/ClassroomController.php`
3. **SubjectController** - `app/Http/Controllers/Api/SubjectController.php`

### 🛣️ Routes
**File:** `routes/api.php`

#### CLASSROOMS
```
GET    /api/classrooms
POST   /api/classrooms
GET    /api/classrooms/{id}
PUT    /api/classrooms/{id}
DELETE /api/classrooms/{id}
GET    /api/classrooms/{id}/students
```

#### SUBJECTS
```
GET    /api/subjects
POST   /api/subjects
GET    /api/subjects/{id}
PUT    /api/subjects/{id}
DELETE /api/subjects/{id}
GET    /api/subjects/{id}/students
```

#### STUDENTS (Repository Pattern)
```
GET    /api/students
POST   /api/students
GET    /api/students/{id}
PUT    /api/students/{id}
DELETE /api/students/{id}
```

#### Advanced Queries (Bài 4)
```
GET    /api/students/class/{classId}
GET    /api/students/{id}/subjects
GET    /api/students/statistics/by-class
GET    /api/students-with-subject-count
```

#### Subject Registration
```
POST   /api/students/{id}/register-subject/{subjectId}
DELETE /api/students/{id}/subjects/{subjectId}
PUT    /api/students/{id}/subjects/{subjectId}/score
```

#### Scopes (Bài 5)
```
GET    /api/students/scope/active
```

### 📝 Response Format

**Success:**
```json
{
    "success": true,
    "message": "Lấy danh sách sinh viên thành công",
    "data": [...]
}
```

**Error:**
```json
{
    "success": false,
    "message": "Lỗi xác thực",
    "errors": {...}
}
```

---

## 📂 Cấu trúc dự án

```
CaoDuyDuong_BKT/
├── app/
│   ├── Models/
│   │   ├── Classroom.php           ✅ Bài 3
│   │   ├── Student.php             ✅ Bài 3, 5
│   │   └── Subject.php             ✅ Bài 3
│   ├── Repositories/
│   │   ├── StudentRepositoryInterface.php    ✅ Bài 6
│   │   └── StudentRepository.php             ✅ Bài 6
│   ├── Http/Controllers/
│   │   ├── Api/
│   │   │   ├── StudentController.php         ✅ Bài 7
│   │   │   ├── ClassroomController.php       ✅ Bài 7
│   │   │   └── SubjectController.php         ✅ Bài 7
│   │   ├── QueryController.php               ✅ Bài 4
│   │   └── ExampleController.php             📚 Documentation
│   └── Providers/
│       └── AppServiceProvider.php            ✅ Bài 6
├── database/
│   └── migrations/
│       ├── ...create_classrooms_table.php    ✅ Bài 2
│       ├── ...create_students_table.php      ✅ Bài 2
│       ├── ...create_subjects_table.php      ✅ Bài 2
│       └── ...create_student_subject_table.php ✅ Bài 2
├── routes/
│   ├── api.php                     ✅ Bài 7
│   └── web.php                     📚 Examples
├── API_DOCUMENTATION.md            📚 Full documentation
└── README.md
```

---

## 🚀 Cách sử dụng

### 1. Lấy danh sách sinh viên
```bash
curl http://localhost:8000/api/students
```

### 2. Tạo sinh viên mới
```bash
curl -X POST http://localhost:8000/api/students \
  -H "Content-Type: application/json" \
  -d '{
    "student_name": "Nguyễn Văn A",
    "class_id": 1,
    "active": true
  }'
```

### 3. Lấy sinh viên lớp CNTT1
```bash
curl http://localhost:8000/api/students/class/CNTT1
```

### 4. Đăng ký môn học
```bash
curl -X POST http://localhost:8000/api/students/1/register-subject/1 \
  -H "Content-Type: application/json" \
  -d '{"score": null}'
```

### 5. Cập nhật điểm
```bash
curl -X PUT http://localhost:8000/api/students/1/subjects/1/score \
  -H "Content-Type: application/json" \
  -d '{"score": 8.5}'
```

---

## 📚 Web Routes để xem ví dụ

```
GET /test-queries                  - Bài 4: Query examples
GET /examples/all                  - Toàn bộ ví dụ
GET /examples/migrations           - Migrations
GET /examples/relationships        - Relationships
GET /examples/queries              - Queries
GET /examples/scopes              - Scopes
GET /examples/repository          - Repository Pattern
GET /examples/api                 - API Documentation
```

---

## ✨ Tính năng chính

✅ **Bài 2:** Migrations với Foreign Keys & Cascade Delete
✅ **Bài 3:** Eloquent Relationships (1-n, n-n) 
✅ **Bài 4:** Query Builder & Advanced Eloquent (4 truy vấn)
✅ **Bài 5:** Local Scope & Global Scope
✅ **Bài 6:** Repository Pattern (Interface + Implementation)
✅ **Bài 7:** Full REST API với JSON chuẩn

---

## 📖 Tài liệu

- **API_DOCUMENTATION.md** - Tài liệu API chi tiết
- **app/Http/Controllers/ExampleController.php** - Ví dụ toàn bộ
- **app/Repositories/** - Repository Pattern implementation

---

**🎓 Hoàn thành tất cả 7 bài tập!**

---

*Ngày hoàn thành: 17/04/2026*
