<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Đăng nhập | {{ config('app.name', 'Laravel') }}</title>
    <link rel="stylesheet" href="{{ asset('public/assets/icons/cartzilla-icons.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/css/theme.min.css') }}" />
</head>
<body>
<main class="content-wrapper w-100 px-3 ps-lg-5 pe-lg-4 mx-auto" style="max-width: 1920px">
    <div class="d-lg-flex">
        <div class="d-flex flex-column min-vh-100 w-100 py-4 mx-auto me-lg-5" style="max-width: 416px">
            <header class="navbar px-0 pb-4">
                <a class="navbar-brand" href="{{ route('frontend.home') }}">{{ config('app.name', 'Laravel') }}</a>
            </header>
            <h1 class="h2 mt-auto">Đăng nhập</h1>
            <div class="nav fs-sm mb-4">
                Bạn chưa có tài khoản? <a class="nav-link text-decoration-underline p-0 ms-2" href="{{ route('user.dangky') }}">Đăng ký</a>
            </div>
            @if(session('warning'))
                <div class="alert alert-danger" role="alert">{{ session('warning') }}</div>
            @endif
            <form method="post" action="{{ route('login') }}" class="needs-validation" novalidate>
                @csrf
                <div class="position-relative mb-4">
                    <label class="form-label">Email hoặc Tên đăng nhập</label>
                    <input type="text" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required />
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required />
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check me-2">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }} />
                        <label for="remember" class="form-check-label">Ghi nhớ đăng nhập</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-lg btn-primary w-100">Đăng nhập</button>
            </form>
            @if (Route::has('password.request'))
                <div class="nav fs-sm mt-3">
                    <a class="nav-link animate-underline p-0" href="{{ route('password.request') }}">
                        <span class="animate-target">Quên mật khẩu?</span>
                    </a>
                </div>
            @endif
            <div class="d-flex align-items-center my-4">
                <hr class="w-100 m-0">
                <span class="text-body-emphasis fw-medium text-nowrap mx-4">hoặc đăng nhập với</span>
                <hr class="w-100 m-0">
            </div>
            <a href="{{ route('google.login') }}" class="btn btn-lg btn-outline-secondary w-100 px-2">
                <i class="ci-google ms-1 me-1"></i> Google
            </a>

            <footer class="mt-auto pt-4">
                <p class="fs-xs mb-0">Bản quyền &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}.</p>
            </footer>
        </div>
    </div>
</main>
<script src="{{ asset('public/assets/js/theme.min.js') }}"></script>
</body>
</html>