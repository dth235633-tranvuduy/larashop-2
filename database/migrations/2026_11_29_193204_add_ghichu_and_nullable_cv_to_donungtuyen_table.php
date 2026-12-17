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
        Schema::table('donungtuyen', function (Blueprint $table) {
            // CV không bắt buộc khi nộp đơn, và form ứng tuyển có ô ghi chú
            // nhưng bảng chưa có cột chứa — bổ sung để form hoạt động thật.
            $table->string('cv_path')->nullable()->change();
            $table->text('ghichu')->nullable()->after('vitri');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donungtuyen', function (Blueprint $table) {
            $table->dropColumn('ghichu');
            $table->string('cv_path')->nullable(false)->change();
        });
    }
};
