# BÀI TẬP CHƯƠNG 4 - QUẢN LÝ SINH VIÊN

## 📋 Tóm tắt các Bài tập

### ✅ Bài 1: Vẽ ERD
- Quan hệ 1-n: Classroom ↔ Student
- Quan hệ n-n: Student ↔ Subject (qua bảng pivot student_subject)
- Attributes: PK, FK, score, registered_at

### ✅ Bài 2: Migrations & Models
- ✓ Migration Classroom: `database/migrations/2026_04_17_033311_create_classrooms_table.php`
- ✓ Migration Student: `database/migrations/2026_04_17_033312_create_students_table.php`
  - Có Foreign Key với Cascade Delete
- ✓ Migration Subject: `database/migrations/2026_04_17_033312_create_subjects_table.php`
- ✓ Migration Pivot: `database/migrations/2026_04_17_033313_create_student_subject_table.php`

### ✅ Bài 3: Eloquent Relationships
- `Classroom::hasMany(Student::class)` ✓
- `Student::belongsTo(Classroom::class)` ✓
- `Student::belongsToMany(Subject::class)` ✓
- `Subject::belongsToMany(Student::class)` ✓

### ✅ Bài 4: Query Builder & Advanced Eloquent

#### Câu 1: Lấy sinh viên lớp "CNTT1"
```php
// Cách 1: Eloquent
$students = Student::whereHas('classroom', function ($query) {
    $query->where('class_name', 'CNTT1');
})->get();

// Cách 2: Query Builder
$students = DB::table('students')
    ->join('classrooms', 'students.class_id', '=', 'classrooms.id')
    ->where('classrooms.class_name', 'CNTT1')
    ->select('students.*')
    ->get();
```

#### Câu 2: Môn học mà sinh viên ID=5 đã đăng ký
```php
// Cách 1: Eloquent
$student = Student::find(5);
$subjects = $student->subjects()->get();

// Cách 2: Query Builder
$subjects = DB::table('subjects')
    ->join('student_subject', 'subjects.id', '=', 'student_subject.subject_id')
    ->where('student_subject.student_id', 5)
    ->select('subjects.*')
    ->get();
```

#### Câu 3: Đếm sinh viên theo lớp
```php
// Cách 1: Eloquent withCount
$classrooms = Classroom::withCount('students')->get();

// Cách 2: Query Builder
$counts = DB::table('classrooms')
    ->leftJoin('students', 'classrooms.id', '=', 'students.class_id')
    ->select('classrooms.id', 'classrooms.class_name', 
        DB::raw('COUNT(students.id) as total_students'))
    ->groupBy('classrooms.id', 'classrooms.class_name')
    ->get();
```

#### Câu 4: Sinh viên kèm số lượng môn (LEFT JOIN + groupBy)
```php
// Cách 1: Eloquent withCount
$students = Student::withCount('subjects')->get();

// Cách 2: Query Builder
$students = DB::table('students')
    ->leftJoin('student_subject', 'students.id', '=', 'student_subject.student_id')
    ->select('students.id', 'students.student_name',
        DB::raw('COUNT(student_subject.subject_id) as subjects_count'))
    ->groupBy('students.id', 'students.student_name')
    ->get();
```

### ✅ Bài 5: Local Scope & Global Scope

#### Local Scope - scopeActive()
```php
// Model Student
public function scopeActive($query) {
    return $query->where('active', true);
}

// Sử dụng
$activeStudents = Student::active()->get();
```

#### Global Scope - Sắp xếp theo tên tăng dần
```php
// Model Student
protected static function booted() {
    static::addGlobalScope('orderByName', function (Builder $builder) {
        $builder->orderBy('student_name', 'asc');
    });
}

// Tất cả query của Student tự động sắp xếp theo tên
$students = Student::all(); // Đã sắp xếp
```

### ✅ Bài 6: Repository Pattern

#### Repository Interface
```php
// app/Repositories/StudentRepositoryInterface.php
interface StudentRepositoryInterface {
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function studentsByClass($classId);
    public function registerSubject($studentId, $subjectId);
    // ... các method khác
}
```

#### Repository Implementation
```php
// app/Repositories/StudentRepository.php
class StudentRepository implements StudentRepositoryInterface {
    // Implementation của tất cả methods
}
```

#### Binding trong AppServiceProvider
```php
// app/Providers/AppServiceProvider.php
public function register(): void {
    $this->app->bind(StudentRepositoryInterface::class, StudentRepository::class);
}
```

#### Sử dụng trong Controller
```php
public function __construct(StudentRepositoryInterface $repository) {
    $this->repository = $repository;
}
```

### ✅ Bài 7: Full REST API

## 📡 API Endpoints

### CLASSROOMS
```
GET    /api/classrooms              - Lấy tất cả lớp
POST   /api/classrooms              - Tạo lớp mới
GET    /api/classrooms/{id}         - Lấy thông tin lớp
PUT    /api/classrooms/{id}         - Cập nhật lớp
DELETE /api/classrooms/{id}         - Xóa lớp
GET    /api/classrooms/{id}/students - Lấy sinh viên trong lớp
```

### SUBJECTS
```
GET    /api/subjects                - Lấy tất cả môn
POST   /api/subjects                - Tạo môn mới
GET    /api/subjects/{id}           - Lấy thông tin môn
PUT    /api/subjects/{id}           - Cập nhật môn
DELETE /api/subjects/{id}           - Xóa môn
GET    /api/subjects/{id}/students  - Lấy sinh viên của môn
```

### STUDENTS (sử dụng Repository Pattern)
```
GET    /api/students                - Lấy tất cả sinh viên
POST   /api/students                - Tạo sinh viên mới
GET    /api/students/{id}           - Lấy sinh viên
PUT    /api/students/{id}           - Cập nhật sinh viên
DELETE /api/students/{id}           - Xóa sinh viên
```

### Advanced Queries (từ Bài 4)
```
GET    /api/students/class/{classId}         - Sinh viên theo lớp
GET    /api/students/{id}/subjects           - Môn của sinh viên
GET    /api/students/statistics/by-class     - Thống kê theo lớp
GET    /api/students-with-subject-count      - Sinh viên + số môn
```

### Subject Registration
```
POST   /api/students/{id}/register-subject/{subjectId}        - Đăng ký môn
DELETE /api/students/{id}/subjects/{subjectId}                - Hủy đăng ký
PUT    /api/students/{id}/subjects/{subjectId}/score          - Cập nhật điểm
```

### Scopes (từ Bài 5)
```
GET    /api/students/scope/active   - Lấy sinh viên active
```

## 📝 API Response Format

### Success Response
```json
{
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
}
```

### Error Response
```json
{
    "success": false,
    "message": "Lỗi xác thực",
    "errors": {
        "student_name": ["Trường student_name là bắt buộc"],
        "class_id": ["class_id phải là một ID lớp hợp lệ"]
    }
}
```

## 🛠️ Sử dụng

### Tạo sinh viên mới
```bash
curl -X POST http://localhost/api/students \
  -H "Content-Type: application/json" \
  -d '{
    "student_name": "Nguyễn Văn A",
    "class_id": 1,
    "active": true
  }'
```

### Lấy sinh viên
```bash
curl http://localhost/api/students/1
```

### Đăng ký môn học
```bash
curl -X POST http://localhost/api/students/1/register-subject/1 \
  -H "Content-Type: application/json" \
  -d '{
    "score": null
  }'
```

### Cập nhật điểm
```bash
curl -X PUT http://localhost/api/students/1/subjects/1/score \
  -H "Content-Type: application/json" \
  -d '{
    "score": 8.5
  }'
```

### Lấy sinh viên lớp CNTT1
```bash
curl http://localhost/api/students/class/CNTT1
```

## 📂 Cấu trúc thư mục

```
app/
├── Models/
│   ├── Classroom.php         # ✓ Bài 3
│   ├── Student.php           # ✓ Bài 5 (scopes)
│   └── Subject.php           # ✓ Bài 3
├── Repositories/
│   ├── StudentRepositoryInterface.php   # ✓ Bài 6
│   └── StudentRepository.php            # ✓ Bài 6
├── Http/
│   └── Controllers/
│       ├── Api/
│       │   ├── StudentController.php    # ✓ Bài 7
│       │   ├── ClassroomController.php  # ✓ Bài 7
│       │   └── SubjectController.php    # ✓ Bài 7
│       ├── QueryController.php          # ✓ Bài 4
│       └── ExampleController.php        # Documentation
├── Providers/
│   └── AppServiceProvider.php           # ✓ Bài 6 (binding)
database/
└── migrations/
    ├── 2026_04_17_033311_create_classrooms_table.php      # ✓ Bài 2
    ├── 2026_04_17_033312_create_students_table.php        # ✓ Bài 2
    ├── 2026_04_17_033312_create_subjects_table.php        # ✓ Bài 2
    └── 2026_04_17_033313_create_student_subject_table.php # ✓ Bài 2
routes/
├── api.php               # ✓ Bài 7
└── web.php              # Examples
```

## 🎯 Tính năng chính

✅ **Bài 2**: Migrations với Foreign Keys & Cascade Delete
✅ **Bài 3**: Eloquent Relationships (1-n, n-n)
✅ **Bài 4**: Query Builder & Advanced Eloquent
✅ **Bài 5**: Local Scope (scopeActive) & Global Scope (orderByName)
✅ **Bài 6**: Repository Pattern (Interface + Implementation)
✅ **Bài 7**: Full REST API với JSON response chuẩn

## 📚 Để học thêm

- Xem các controllers: `app/Http/Controllers/Api/`
- Xem queries: `app/Http/Controllers/QueryController.php`
- Xem relationships: `app/Models/Student.php`
- Xem repository: `app/Repositories/StudentRepository.php`

---

**Hoàn thành tất cả 7 bài tập! ✓**
