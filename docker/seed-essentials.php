<?php

/**
 * Nạp dữ liệu thiết yếu khi container khởi động (chạy bởi docker/start.sh).
 *
 * - Tạo 5 trạng thái đơn hàng mà code tra cứu theo tên — thiếu chúng thì
 *   luồng đặt hàng/trang đơn hàng sẽ lỗi trên một database trắng.
 * - Tạo tài khoản admin đầu tiên nếu có khai báo ADMIN_EMAIL +
 *   ADMIN_PASSWORD trong biến môi trường (chỉ tạo khi chưa tồn tại).
 *
 * Mọi thao tác đều an toàn khi chạy lặp lại (idempotent).
 */

use App\Models\TinhTrang;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Hash;

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

foreach (['Chờ xác nhận', 'Đã xác nhận', 'Đang giao', 'Đã giao', 'Đã hủy'] as $status) {
    TinhTrang::firstOrCreate(['tinhtrang' => $status]);
}

$email = (string) (getenv('ADMIN_EMAIL') ?: '');
$password = (string) (getenv('ADMIN_PASSWORD') ?: '');

if ($email !== '' && $password !== '' && ! User::where('email', $email)->exists()) {
    User::create([
        'name' => (string) (getenv('ADMIN_NAME') ?: 'Quản trị viên'),
        'email' => $email,
        'password' => Hash::make($password),
        'role' => 'admin',
    ]);
    echo "Đã tạo tài khoản admin: {$email}\n";
}

echo "Dữ liệu thiết yếu đã sẵn sàng.\n";
