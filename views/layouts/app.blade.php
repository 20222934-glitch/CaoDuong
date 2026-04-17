<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bài tập Chương 4 - Quản lý Sinh viên')</title>
    <link rel="stylesheet" href="{{ asset('css/lessons.css') }}">
    <style>
        /* Override CSS nếu cần */
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <a href="/" class="logo">📚 Quản lý Sinh viên</a>
            <nav>
                <a href="/">Trang chủ</a>
                <a href="/bai1">Bài 1</a>
                <a href="/bai2">Bài 2</a>
                <a href="/bai3">Bài 3</a>
                <a href="/bai4">Bài 4</a>
                <a href="/bai5">Bài 5</a>
                <a href="/bai6">Bài 6</a>
                <a href="/bai7">Bài 7</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <main>
            @yield('content')
        </main>
    </div>

    <footer>
        <p>&copy; 2026 Chương 4: Quản lý Sinh viên | Bài tập Laravel nâng cao</p>
    </footer>
</body>
</html>
