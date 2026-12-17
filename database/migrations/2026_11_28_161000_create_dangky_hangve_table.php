<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Khách đăng ký nhận thông báo khi sản phẩm hết hàng được nhập lại.
     * da_co_hang chuyển thành true khi phiếu nhập làm tồn kho tăng từ 0.
     */
    public function up(): void
    {
        Schema::create('dangky_hangve', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sanpham_id')->constrained('sanpham')->cascadeOnDelete();
            $table->string('lien_he', 100);
            $table->boolean('da_co_hang')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dangky_hangve');
    }
};
