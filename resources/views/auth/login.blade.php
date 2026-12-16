<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light">

        <title>Đăng nhập - MGST</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="mgst-login-screen">
        <main class="login-canvas">
            <div class="login-frame" aria-label="Khung đăng nhập MGST">
                <section class="login-card" aria-labelledby="login-title">
                    <a class="login-brand" href="/" aria-label="MGST">
                        <span id="login-title">MGST</span>
                    </a>
                    <p class="login-subtitle">Đăng nhập hệ thống quản lý sinh viên</p>

                    <form class="login-form" data-demo-login-form data-login-redirect="{{ route('admin.dashboard') }}">
                        <label for="login-username">Tên đăng nhập</label>
                        <input id="login-username" name="username" type="text" autocomplete="username" placeholder="Nhập tên đăng nhập">

                        <label for="login-password">Mật khẩu</label>
                        <input id="login-password" name="password" type="password" autocomplete="current-password" placeholder="Nhập mật khẩu">

                        <p class="login-message" data-demo-login-message role="status" aria-live="polite" hidden></p>
                        <button type="submit">Đăng nhập</button>
                    </form>

                    <p class="login-footer">Hệ thống quản lý sinh viên MGST</p>
                </section>
            </div>
        </main>
    </body>
</html>
