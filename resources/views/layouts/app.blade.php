<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>@yield('title', 'Phú Xuân Blog')</title>
</head>
<body>

    @include('components.navbar')

    <main class="container mt-4 min-vh-100">
        @yield('content')
    </main>

    <footer class="bg-light text-center py-3 mt-4 border-top">
        <p class="mb-0">© 2024 Đại học Phú Xuân - Khoa CNTT</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>