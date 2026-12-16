<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light">

        <title>@yield('title', 'Thời khóa biểu - MGST')</title>

        <script>
            window.mgstStudentData = {{ \Illuminate\Support\Js::from($studentPageData) }};
        </script>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="student-dashboard">
        <div class="demo-notice" data-demo-notice role="status" aria-live="polite" hidden></div>
        <div class="student-shell">
            <aside class="student-sidebar" aria-label="Điều hướng sinh viên">
                <a class="student-brand" href="{{ route('student.schedule') }}" aria-label="MGST - Thời khóa biểu">
                    <span class="student-brand-mark">MG</span>
                    <span class="student-brand-name">MGST</span>
                </a>

                <nav class="student-nav">
                    <a class="student-nav-link{{ request()->routeIs('student.schedule') ? ' is-active' : '' }}" href="{{ route('student.schedule') }}" @if (request()->routeIs('student.schedule')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M8 3v4M16 3v4M4 10h16M8 14h3"/></svg>
                        <span>Lịch học</span>
                    </a>
                    <a class="student-nav-link{{ request()->routeIs('student.results') ? ' is-active' : '' }}" href="{{ route('student.results') }}" @if (request()->routeIs('student.results')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>
                        <span>Kết quả học tập</span>
                    </a>
                </nav>

                <form class="student-logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="student-logout" type="submit">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                        <span>Đăng xuất</span>
                    </button>
                </form>
            </aside>

            <div class="student-main">
                <header class="student-topbar">
                    <h1>@yield('heading', 'Thời khóa biểu')</h1>
                    <div class="student-topbar-user">
                        <span class="student-welcome">Xin chào, {{ $student->full_name }}</span>
                        <span class="student-avatar" data-student-avatar aria-hidden="true">S</span>
                        <span class="student-user-name" data-student-name>{{ $student->full_name }}</span>
                    </div>
                </header>

                <main class="student-content">
                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
