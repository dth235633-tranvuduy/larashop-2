<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('donhang', function (Blueprint $table) {
            // Khách đã bấm "Tôi đã chuyển khoản" và đang chờ shop đối soát:
            // mới chỉ là lời báo của khách, da_thanh_toan vẫn false cho tới
            // khi admin xác nhận đã nhận được tiền.
            $table->boolean('cho_xac_nhan_thanh_toan')->default(false)->after('da_thanh_toan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donhang', function (Blueprint $table) {
            $table->dropColumn('cho_xac_nhan_thanh_toan');
        });
    }
};
