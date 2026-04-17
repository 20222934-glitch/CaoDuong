# 📚 Bài tập Chương 4: Quản lý Sinh viên

## ✅ Hoàn thành tất cả 7 bài tập

Hệ thống này bao gồm 7 bài tập về Laravel, từ cơ bản đến nâng cao.

---

## 🌐 Truy cập web

```
http://127.0.0.1:8000/bai1  - Bài 1: ERD
http://127.0.0.1:8000/bai2  - Bài 2: Migrations & Models
http://127.0.0.1:8000/bai3  - Bài 3: Eloquent Relationships
http://127.0.0.1:8000/bai4  - Bài 4: Query Builder & Eloquent
http://127.0.0.1:8000/bai5  - Bài 5: Local & Global Scopes
http://127.0.0.1:8000/bai6  - Bài 6: Repository Pattern
http://127.0.0.1:8000/bai7  - Bài 7: REST API
```

---

## 📡 API Base URL

```
http://127.0.0.1:8000/api
```

### API Endpoints

- **Classrooms:** GET/POST /api/classrooms, GET/PUT/DELETE /api/classrooms/{id}
- **Subjects:** GET/POST /api/subjects, GET/PUT/DELETE /api/subjects/{id}
- **Students:** GET/POST /api/students, GET/PUT/DELETE /api/students/{id}
- **Advanced Queries:** /api/students/class/{classId}, /api/students/{id}/subjects, v.v...

---

## 🗄️ Database Setup

### ⚠️ Bạn CÓ cần kết nối Database!

Hệ thống này cần **MySQL** hoạt động để chạy. Bạn có 3 lựa chọn:

### Lựa chọn 1: XAMPP (Easiest)

1. **Mở XAMPP Control Panel**
   - Click "Start" cho Apache
   - Click "Start" cho MySQL

2. **Cấu hình .env file**
   ```bash
   cp .env.example .env
   ```
   
   Chỉnh sửa các dòng này trong `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cao_duy_duong_bkt
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Tạo Database**
   - Mở phpMyAdmin: http://localhost/phpmyadmin
   - Click "New" → Tạo database: `cao_duy_duong_bkt`

4. **Chạy migration**
   ```bash
   php artisan migrate
   ```
   
   Sẽ tạo 4 bảng: classrooms, students, subjects, student_subject

5. **Khởi động Laravel**
   ```bash
   php artisan serve
   ```
   
   Truy cập: http://127.0.0.1:8000

---

### Lựa chọn 2: Docker

```bash
docker run -d --name mysql -e MYSQL_ROOT_PASSWORD=root -p 3306:3306 mysql:8.0
php artisan migrate
php artisan serve
```

---

### Lựa chọn 3: Server Local (WAMP)

Tương tự XAMPP nhưng sử dụng WAMP thay vì XAMPP.

---

## 🚀 Chạy từ hình

### Step 1: Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
```

### Step 2: Database
```bash
# Chắc chắn MySQL đang chạy trên XAMPP/WAMP/Docker
# Tạo database: cao_duy_duong_bkt
php artisan migrate
```

### Step 3: Khởi động
```bash
php artisan serve
```

### Step 4: Truy cập
```
Web: http://127.0.0.1:8000
API: http://127.0.0.1:8000/api
```

---

## 📝 Dữ liệu Test

Để có dữ liệu để test, bạn có thể tạo seeder:

```bash
php artisan tinker
```

Sau đó nhập:

```php
\App\Models\Classroom::create(['class_name' => 'CNTT1']);
\App\Models\Classroom::create(['class_name' => 'CNTT2']);
\App\Models\Subject::create(['subject_name' => 'Toán']);
\App\Models\Subject::create(['subject_name' => 'Lý']);
\App\Models\Student::create(['student_name' => 'Nguyễn Văn A', 'class_id' => 1, 'active' => true]);
\App\Models\Student::create(['student_name' => 'Trần Thị B', 'class_id' => 1, 'active' => true]);
```

---

## 📋 Cách sử dụng API

### Lấy tất cả sinh viên
```bash
curl http://127.0.0.1:8000/api/students
```

### Tạo sinh viên mới
```bash
curl -X POST http://127.0.0.1:8000/api/students \
  -H "Content-Type: application/json" \
  -d '{
    "student_name": "Nguyễn Văn C",
    "class_id": 1,
    "active": true
  }'
```

### Đăng ký môn học
```bash
curl -X POST http://127.0.0.1:8000/api/students/1/register-subject/1 \
  -H "Content-Type: application/json" \
  -d '{"score": null}'
```

### Cập nhật điểm
```bash
curl -X PUT http://127.0.0.1:8000/api/students/1/subjects/1/score \
  -H "Content-Type: application/json" \
  -d '{"score": 8.5}'
```

---

## 🎓 7 Bài tập

### ✅ Bài 1: Vẽ ERD
- Quan hệ 1-n: Classroom ↔ Student
- Quan hệ n-n: Student ↔ Subject (qua pivot)

### ✅ Bài 2: Migrations & Models
- 4 migrations: classrooms, students, subjects, student_subject
- Foreign Keys với Cascade Delete

### ✅ Bài 3: Eloquent Relationships
- hasMany(), belongsTo()
- belongsToMany() với withPivot()

### ✅ Bài 4: Query Builder & Advanced Eloquent
- Query 1: Sinh viên theo lớp
- Query 2: Môn của sinh viên
- Query 3: Thống kê sinh viên/lớp
- Query 4: Sinh viên + số môn (LEFT JOIN + groupBy)

### ✅ Bài 5: Local & Global Scopes
- scopeActive(): Local Scope
- Global Scope: Sắp xếp theo tên

### ✅ Bài 6: Repository Pattern
- StudentRepositoryInterface
- StudentRepository implementation
- Dependency Injection

### ✅ Bài 7: REST API
- CRUD API cho tất cả resources
- Advanced queries
- Subject registration

---

## 📂 Cấu trúc file

```
app/
├── Models/
│   ├── Classroom.php
│   ├── Student.php
│   └── Subject.php
├── Repositories/
│   ├── StudentRepositoryInterface.php
│   └── StudentRepository.php
├── Http/Controllers/
│   ├── Api/
│   │   ├── StudentController.php
│   │   ├── ClassroomController.php
│   │   └── SubjectController.php
│   ├── ExercisesController.php
│   └── ExampleController.php
└── Providers/
    └── AppServiceProvider.php

database/
└── migrations/
    ├── 2026_04_17_033311_create_classrooms_table.php
    ├── 2026_04_17_033312_create_students_table.php
    ├── 2026_04_17_033312_create_subjects_table.php
    └── 2026_04_17_033313_create_student_subject_table.php

resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php
│   ├── lessons/
│   │   ├── bai1.blade.php
│   │   ├── bai2.blade.php
│   │   ├── bai3.blade.php
│   │   ├── bai4.blade.php
│   │   ├── bai5.blade.php
│   │   ├── bai6.blade.php
│   │   └── bai7.blade.php
│   └── home.blade.php
└── css/
    ├── lessons.css (Custom CSS)
    └── app.css

routes/
├── api.php (API Routes)
└── web.php (Web Routes)
```

---

## 💡 Tips

- **Xem logs:** `tail -f storage/logs/laravel.log`
- **Reset database:** `php artisan migrate:refresh`
- **Xóa cache:** `php artisan cache:clear`
- **Kiểm tra errors:** `php artisan tinker` và chạy queries

---

## ❓ Troubleshooting

### Error: SQLSTATE[HY000]: General error - Cannot connect to MySQL

**Giải pháp:**
- Kiểm tra MySQL đang chạy: `mysql -u root`
- Kiểm tra `.env` database settings
- Tạo database: `cao_duy_duong_bkt`

### Error: No migration files found

**Giải pháp:**
- Chạy: `php artisan migrate --path=database/migrations`

### CSS không load

**Giải pháp:**
- Run: `php artisan storage:link`
- Check: asset('css/lessons.css') trong HTML

---

## ✅ Hoàn thành!

Bạn đã hoàn thành tất cả 7 bài tập về Quản lý Sinh viên.

Thưởng thức việc học Laravel! 🎓

---

**Version:** 1.0  
**Date:** 2026-04-17  
**Author:** Laravel Student Management System
