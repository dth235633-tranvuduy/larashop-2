<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Thông tin hoàn tiền khách cung cấp khi chọn "Trả hàng — hoàn tiền":
     * cửa hàng chuyển khoản lại vào đúng tài khoản này trong 2–5 ngày làm việc
     * sau khi yêu cầu hoàn tất.
     */
    public function up(): void
    {
        Schema::table('yeucaudoitra', function (Blueprint $table) {
            $table->string('sdt_hoan_tien', 20)->nullable()->after('lydo');
            $table->string('ngan_hang', 100)->nullable()->after('sdt_hoan_tien');
            $table->string('so_tai_khoan', 30)->nullable()->after('ngan_hang');
            $table->string('ten_chu_tai_khoan', 100)->nullable()->after('so_tai_khoan');
            $table->text('ghichu_hoan_tien')->nullable()->after('ten_chu_tai_khoan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('yeucaudoitra', function (Blueprint $table) {
            $table->dropColumn(['sdt_hoan_tien', 'ngan_hang', 'so_tai_khoan', 'ten_chu_tai_khoan', 'ghichu_hoan_tien']);
        });
    }
};
