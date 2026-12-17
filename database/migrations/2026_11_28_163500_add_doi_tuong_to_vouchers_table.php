<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Đối tượng được áp dụng mã giảm giá:
     * tat_ca | khach_hang | nhan_vien | khach_vang_lai.
     * Mã cũ mặc định áp dụng cho tất cả.
     */
    public function up(): void
    {
        Schema::table('vouchers', function (Blueprint $table): void {
            $table->string('doi_tuong', 20)->default('tat_ca')->after('trangthai');
        });
    }

    public function down(): void
    {
        Schema::table('vouchers', function (Blueprint $table): void {
            $table->dropColumn('doi_tuong');
        });
    }
};
