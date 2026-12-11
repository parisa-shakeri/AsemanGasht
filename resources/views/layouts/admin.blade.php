<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'پنل مدیریت | آسمان‌گشت')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
<div class="admin-layout">@include('components.admin-sidebar')
    <main class="admin-main">
        <div class="admin-header">
            <div><h1>@yield('heading')</h1><small class="muted">پنل مدیریت آسمان‌گشت</small></div>
            <div>👤 مدیر سیستم</div>
            <?php if (auth()->check()): ?>

            <form action="{{ route('admin.auth.logout') }}" method="POST"
                  onsubmit="return confirm('آیا از خروج از حساب کاربری خود اطمینان دارید؟')">
                @csrf
                @method('DELETE')

                <button type="submit">خروج</button>
            </form>

            <?php endif; ?>
        </div>@yield('content')</main>
</div>
@vite('resources/js/app.js')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
